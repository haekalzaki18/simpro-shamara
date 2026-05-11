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

    protected $casts = [
        'production_date' => 'date',
        'target_porsi' => 'integer',
        'realisasi_porsi' => 'integer',
        'toleransi_persen' => 'decimal:2',
    ];

    // Hitung target dengan toleransi
    public function getTargetDenganToleransiAttribute(): int
    {
        return (int) round($this->target_porsi * (1 + $this->toleransi_persen / 100));
    }

    // Hitung selisih (positif = over, negatif = deficit)
    public function getSelisihAttribute(): int
    {
        if (!$this->realisasi_porsi) return 0;
        return $this->realisasi_porsi - $this->target_dengan_toleransi;
    }

    // Status produksi
    public function getStatusWasteAttribute(): string
    {
        if (!$this->realisasi_porsi) return 'pending';
        if ($this->selisih > 0) return 'over';
        if ($this->selisih < 0) return 'deficit';
        return 'normal';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productionMaterials(): HasMany
    {
        return $this->hasMany(ProductionMaterial::class, 'production_id');
    }
}