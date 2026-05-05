<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Production extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi ke Produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // JALUR BARU: Kita ganti namanya agar tidak bentrok dengan apapun!
    public function productionMaterials(): HasMany
    {
        return $this->hasMany(ProductionMaterial::class, 'production_id');
    }
}