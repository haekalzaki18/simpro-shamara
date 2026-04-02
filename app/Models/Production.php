<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Mengubah data keranjang jadi JSON
    protected $casts = [
        'materials' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // SIHIR AUTO-POTONG STOK (VERSI SUPER CERDAS)
    protected static function booted()
    {
        static::created(function ($production) {
            $product = $production->product;
            $namaProduk = $product ? $product->name : 'Produk';
            
            // DETEKSI 1: Apakah resep diisi langsung di halaman "New Production"?
            if (is_array($production->materials) && count($production->materials) > 0) {
                foreach ($production->materials as $item) {
                    if (isset($item['material_id']) && isset($item['quantity'])) {
                        $material = Material::find($item['material_id']);
                        if ($material) {
                            $totalDeduction = $item['quantity'] * $production->quantity_product;
                            $material->decrement('stock', $totalDeduction);

                            StockTransaction::create([
                                'material_id' => $material->id,
                                'type' => 'keluar',
                                'quantity' => $totalDeduction,
                                'keterangan' => "Auto Produksi: {$production->quantity_product} {$namaProduk}"
                            ]);
                        }
                    }
                }
            }
            // DETEKSI 2: Jika kosong, ambil dari Master Produk (Halaman Products & Resep)
            elseif ($product && $product->materials?->count() > 0) {
                foreach ($product->materials as $material) {
                    // Mengambil data resep dari tabel pivot (material_product)
                    $totalDeduction = $material->pivot->quantity * $production->quantity_product;
                    
                    $material->decrement('stock', $totalDeduction);

                    StockTransaction::create([
                        'material_id' => $material->id,
                        'type' => 'keluar',
                        'quantity' => $totalDeduction,
                        'keterangan' => "Auto Produksi: {$production->quantity_product} {$namaProduk}"
                    ]);
                }
            }
        });
    }
}