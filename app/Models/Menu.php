<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $guarded = [];

    /**
     * Relasi Menu ke Material melalui tabel material_menu.
     */
    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'material_menu')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Relasi untuk Repeater Filament.
     * Ini yang dibutuhkan oleh Repeater::make('materialMenus').
     */
    public function materialMenus(): HasMany
    {
        return $this->hasMany(MaterialMenu::class);
    }

    /**
     * Relasi Menu ke Product melalui tabel menu_product.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'menu_product')
            ->withTimestamps();
    }

    /**
     * Relasi untuk Repeater Product jika nanti dibutuhkan.
     */
    public function menuProducts(): HasMany
    {
        return $this->hasMany(MenuProduct::class);
    }
}