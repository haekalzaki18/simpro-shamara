<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    /**
     * Membebaskan semua field agar bisa diisi mass-assignment.
     */
    protected $guarded = [];

    /**
     * RELASI LAMA:
     * Material bisa dimiliki oleh banyak Product.
     * Relasi ini tetap dipertahankan agar fitur lama tidak error.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'material_product')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * RELASI LAMA:
     * Digunakan oleh pivot MaterialProduct jika masih dipakai.
     */
    public function materialProducts(): HasMany
    {
        return $this->hasMany(MaterialProduct::class);
    }

    /**
     * RELASI BARU:
     * Material bisa digunakan oleh banyak Menu.
     *
     * Contoh:
     * Material: Ayam Potong, Bawang Merah, Bawang Putih
     * Menu: Ayam Bakar
     */
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'material_menu')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * RELASI BARU:
     * Digunakan jika nanti memakai Repeater Filament untuk bahan baku pada menu.
     */
    public function materialMenus(): HasMany
    {
        return $this->hasMany(MaterialMenu::class);
    }
}