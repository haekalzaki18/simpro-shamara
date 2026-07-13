<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * Membebaskan semua field agar bisa diisi mass-assignment.
     */
    protected $guarded = [];

    /**
     * RELASI LAMA:
     * Product langsung memiliki banyak bahan baku.
     * Relasi ini tetap dipertahankan agar fitur lama tidak langsung error.
     */
    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'material_product')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * RELASI LAMA:
     * Digunakan oleh Repeater Filament lama untuk menyimpan bahan baku product.
     */
    public function materialProducts(): HasMany
    {
        return $this->hasMany(MaterialProduct::class);
    }

    /**
     * RELASI BARU:
     * Product / Paket memiliki banyak Menu.
     *
     * Contoh:
     * Product: Meal Box
     * Menu: Ayam Bakar, Roti
     */
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_product')
            ->withTimestamps();
    }

    /**
     * RELASI BARU:
     * Digunakan jika nanti ingin memakai Repeater Filament untuk memilih menu pada product.
     */
    public function menuProducts(): HasMany
    {
        return $this->hasMany(MenuProduct::class);
    }
}