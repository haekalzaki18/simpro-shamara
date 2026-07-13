<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialProduct extends Model
{
    /**
     * Nama tabel pivot lama antara Product dan Material.
     */
    protected $table = 'material_product';

    /**
     * Membebaskan semua field agar bisa diisi mass-assignment.
     */
    protected $guarded = [];

    /**
     * Relasi ke Product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke Material.
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}