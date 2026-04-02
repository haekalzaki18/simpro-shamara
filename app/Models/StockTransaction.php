<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi balik ke Material
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    // SIHIR OTOMATISASI STOK
    protected static function booted()
    {
        static::created(function ($transaction) {
            $material = $transaction->material;
            
            // Jika tipe 'masuk', tambah stok. Jika 'keluar', kurangi stok.
            if ($transaction->type === 'masuk') {
                $material->increment('stock', $transaction->quantity);
            } else {
                $material->decrement('stock', $transaction->quantity);
            }
        });
    }
}