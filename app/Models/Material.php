<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    /**
     * Membebaskan seluruh field agar dapat diisi
     * menggunakan mass assignment.
     */
    protected $guarded = [];

    /**
     * Menjaga ketelitian nilai stok pada proses perhitungan.
     *
     * Tampilan angka menjadi dua desimal diatur pada
     * tabel Filament, bukan melalui cast model.
     */
    protected function casts(): array
    {
        return [
            'stock' => 'decimal:4',
            'min_stock' => 'decimal:4',
        ];
    }

    /**
     * Relasi lama antara Material dan Product.
     *
     * Relasi ini sementara dipertahankan agar bagian lama
     * yang masih menggunakan tabel material_product tidak error.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'material_product'
        )
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Relasi dengan model pivot MaterialProduct.
     */
    public function materialProducts(): HasMany
    {
        return $this->hasMany(MaterialProduct::class);
    }

    /**
     * Relasi final antara Material dan Menu.
     *
     * Kolom quantity pada tabel material_menu menyimpan
     * jumlah bahan baku yang digunakan untuk satu porsi menu.
     */
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(
            Menu::class,
            'material_menu'
        )
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Relasi dengan model pivot MaterialMenu.
     */
    public function materialMenus(): HasMany
    {
        return $this->hasMany(MaterialMenu::class);
    }
}