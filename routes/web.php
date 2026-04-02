<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Models\Order;

// Route untuk mencetak pesanan
Route::get('/order/{order}/print', function (Order $order) {
    return view('print-order', compact('order'));
})->name('order.print');

// Route untuk mengirim pesanan ke Dapur (Produksi)
Route::get('/order/{order}/kirim-dapur', function (App\Models\Order $order) {
    
    foreach($order->items as $item) {
        App\Models\Production::create([
            'product_id' => 1, 
            'quantity_product' => $item->jumlah_porsi,
            'production_date' => $order->tanggal_acara,
            'materials' => '[]', 
        ]);
    }

    return redirect('/admin/productions'); 

})->name('order.kirim_dapur');