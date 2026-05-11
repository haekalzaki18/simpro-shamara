<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Models\Product;
use App\Models\Production;
use Illuminate\Support\Facades\DB;

Route::get('/', fn() => view('home'));

/**
 * 1. ALAMAT PRINT
 */
Route::get('/order/{order}/print', function (Order $order) {
    return view('print-order', compact('order'));
})->name('order.print');

/**
 * 2. ALAMAT KIRIM DAPUR (PERBAIKAN FINAL & INTEGRASI FILAMENT)
 */
Route::get('/order/{order}/kirim-dapur', function (Order $order) {
    
    return DB::transaction(function () use ($order) {
        $stempel = "ORDER_ID_" . $order->id;
        
        // Bersihkan data lama dengan ID yang sama agar tidak duplikat saat tes
        Production::where('materials', 'LIKE', "%{$stempel}%")->delete();

        foreach($order->items as $item) {
            $product = Product::where('name', $item->menu)->first();
            
            if ($product) {
                // ==========================================
                // LANGKAH 1: SIMPAN KE TABEL PRODUCTIONS
                // ==========================================
                $production = Production::create([
                    'product_id'        => $product->id,
                    'quantity_product'  => $item->jumlah_porsi, 
                    'production_date'   => now(),
                    // BUNGKUS DENGAN json_encode AGAR DATABASE MENERIMANYA!
                    'materials'         => json_encode([$stempel]), 
                ]);

                // ==========================================
                // LANGKAH 2: EKSEKUSI POTONG STOK & ISI REPEATER FILAMENT
                // ==========================================
                $resep = DB::table('material_product')->where('product_id', $product->id)->get();

                if ($resep->isNotEmpty()) {
                    $resepUntukFilament = []; // Keranjang penampung data untuk form admin

                    foreach ($resep as $r) {
                        $totalPotong = $r->quantity * $item->jumlah_porsi;

                        // A. Siapkan data untuk diisi ke Form Repeater Filament
                        $resepUntukFilament[] = [
                            'material_id' => $r->material_id,
                            'quantity'    => $totalPotong,
                        ];

                        // B. Potong langsung di tabel materials
                        DB::table('materials')->where('id', $r->material_id)->decrement('stock', $totalPotong);

                        // C. Catat ke histori transaksi stok
                        DB::table('stock_transactions')->insert([
                            'material_id' => $r->material_id,
                            'type'        => 'keluar',
                            'quantity'    => $totalPotong,
                            'keterangan'  => "Kirim Dapur: {$item->jumlah_porsi} {$product->name}",
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }

                    // D. Tembakkan data ke tabel relasi agar muncul di halaman Edit Production Filament!
                    $production->productionMaterials()->createMany($resepUntukFilament);
                }
            }
        }

        return redirect('/admin/orders');
    });
})->name('order.kirim_dapur');
/**
 * 3. HALAMAN PUBLIK
 */
Route::get('/', fn() => view('home'));
Route::get('/contact', fn() => view('contact'));
Route::get('/market/pesanan/create', fn() => view('daftar-pesanan'))->middleware('auth');