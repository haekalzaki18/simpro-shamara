<?php

use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\Production;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'));

Route::get('/contact', fn () => view('contact'));

Route::get('/market/pesanan/create', fn () => view('daftar-pesanan'))
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| PRINT ORDER
|--------------------------------------------------------------------------
*/

Route::get('/order/{order}/print', function (Order $order) {
    return view('print-order', compact('order'));
})->name('order.print');

/*
|--------------------------------------------------------------------------
| KIRIM DAPUR
|--------------------------------------------------------------------------
| - Mengecek seluruh stok terlebih dahulu.
| - Jika stok tidak cukup, proses dibatalkan dan stok tidak berkurang.
| - Jika stok cukup, Production dibuat dan stok dipotong.
|--------------------------------------------------------------------------
*/

Route::get('/order/{order}/kirim-dapur', function (Order $order) {
    $order->load('items');

    if (in_array($order->status, ['in_progress', 'done'], true)) {
        Notification::make()
            ->title('Pesanan sudah diproses')
            ->body('Pesanan ini sudah pernah dikirim ke dapur.')
            ->warning()
            ->send();

        return redirect('/admin/orders');
    }

    return DB::transaction(function () use ($order) {
        $preparedItems = [];

        /*
         * TAHAP 1: CEK SEMUA STOK.
         * Pada tahap ini stok belum dipotong.
         */
        foreach ($order->items as $item) {
            $product = Product::where('name', $item->menu)->first();

            if (! $product) {
                Notification::make()
                    ->title('Product tidak ditemukan')
                    ->body("Product {$item->menu} tidak ditemukan.")
                    ->danger()
                    ->send();

                return redirect('/admin/orders');
            }

            $materialsUsed = $item->materials_used ?? [];

            if (is_string($materialsUsed)) {
                $materialsUsed = json_decode($materialsUsed, true);
            }

            if (empty($materialsUsed) || ! is_array($materialsUsed)) {
                Notification::make()
                    ->title('Total bahan belum diisi')
                    ->body("Isi total bahan yang digunakan untuk menu {$item->menu} terlebih dahulu.")
                    ->warning()
                    ->send();

                return redirect('/admin/orders');
            }

            $checkedMaterials = [];

            foreach ($materialsUsed as $usage) {
                $materialId = $usage['material_id'] ?? null;
                $quantityUsed = (float) ($usage['quantity_used'] ?? 0);

                if (! $materialId || $quantityUsed <= 0) {
                    Notification::make()
                        ->title('Jumlah bahan belum valid')
                        ->body("Jumlah bahan pada menu {$item->menu} belum diisi dengan benar.")
                        ->warning()
                        ->send();

                    return redirect('/admin/orders');
                }

                $material = Material::query()
                    ->lockForUpdate()
                    ->find($materialId);

                if (! $material) {
                    Notification::make()
                        ->title('Bahan baku tidak ditemukan')
                        ->body('Terdapat bahan baku yang tidak tersedia di database.')
                        ->danger()
                        ->send();

                    return redirect('/admin/orders');
                }

                if ((float) $material->stock < $quantityUsed) {
                    Notification::make()
                        ->title('Kirim Dapur dibatalkan')
                        ->body(
                            "Stok {$material->name} tidak mencukupi. " .
                            "Dibutuhkan: {$quantityUsed} {$material->unit}, " .
                            "tersedia: {$material->stock} {$material->unit}."
                        )
                        ->warning()
                        ->persistent()
                        ->send();

                    return redirect('/admin/orders');
                }

                $checkedMaterials[] = [
                    'material' => $material,
                    'quantity_used' => $quantityUsed,
                ];
            }

            $preparedItems[] = [
                'item' => $item,
                'product' => $product,
                'materials' => $checkedMaterials,
            ];
        }

        /*
         * TAHAP 2: SEMUA STOK SUDAH CUKUP.
         * Baru membuat Production dan memotong stok.
         */
        foreach ($preparedItems as $prepared) {
            $item = $prepared['item'];
            $product = $prepared['product'];

            $production = Production::create([
             'order_id'          => $order->id,
            'product_id'        => $product->id,
             'quantity_product'  => $item->jumlah_porsi,
            'target_porsi'      => $item->jumlah_porsi,
            'realisasi_porsi'   => null,
            'toleransi_persen'  => 0,
            'production_date'   => now(),
            'status'            => 'dalam_proses',
            'materials'         => json_encode(['ORDER_ID_' . $order->id]),
            ]);

            $productionMaterials = [];

            foreach ($prepared['materials'] as $usedMaterial) {
                $material = $usedMaterial['material'];
                $quantityUsed = $usedMaterial['quantity_used'];

                DB::table('materials')
                    ->where('id', $material->id)
                    ->decrement('stock', $quantityUsed);

                DB::table('stock_transactions')->insert([
                    'material_id' => $material->id,
                    'type'        => 'keluar',
                    'quantity'    => $quantityUsed,
                    'keterangan'  => "Kirim Dapur: {$item->jumlah_porsi} {$product->name}",
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                $productionMaterials[] = [
                    'material_id' => $material->id,
                    'quantity'    => $quantityUsed,
                ];
            }

            $production->productionMaterials()->createMany($productionMaterials);
        }

        $order->update([
            'status' => 'in_progress',
        ]);

        Notification::make()
            ->title('Berhasil dikirim ke dapur')
            ->body('Pesanan masuk ke daftar produksi dan stok bahan baku telah dikurangi.')
            ->success()
            ->send();

        return redirect('/admin/orders');
    });
})->name('order.kirim_dapur');