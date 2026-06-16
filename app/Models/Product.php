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
     * Bebaskan gembok agar data bisa masuk secara mass-assignment.
     * @var array
     */
    protected $guarded = [];

    /**
     * JALUR 1: Relasi Many-to-Many ke Material.
     * Digunakan untuk kebutuhan logika potong stok otomatis dan perhitungan HPP.
     * 
     * @return BelongsToMany
     */
    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'material_product')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    /**
     * JALUR 2: Relasi One-to-Many ke MaterialProduct (Pivot Model).
     * Relasi ini khusus digunakan agar form Repeater di Filament dapat 
     * membaca dan menyimpan data resep dengan lancar.
     * 
     * @return HasMany
     */
    public function materialProducts(): HasMany
    {
        return $this->hasMany(MaterialProduct::class);
    }
}