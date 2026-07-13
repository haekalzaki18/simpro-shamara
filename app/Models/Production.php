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
        'production_date'  => 'datetime',
        'target_porsi'     => 'integer',
        'realisasi_porsi'  => 'integer',
        'quantity_product' => 'integer',
        'toleransi_persen' => 'decimal:2',
    ];

    public function getTargetDasarAttribute(): int
    {
        $targetPorsi = (int) ($this->target_porsi ?? 0);
        $quantityProduct = (int) ($this->quantity_product ?? 0);

        return $targetPorsi > 0 ? $targetPorsi : $quantityProduct;
    }

    public function getRealisasiDasarAttribute(): int
    {
        return (int) ($this->realisasi_porsi ?? 0);
    }

    public function getTargetDenganToleransiAttribute(): int
    {
        $target = $this->target_dasar;
        $toleransi = (float) ($this->toleransi_persen ?? 0);

        return (int) round($target * (1 + $toleransi / 100));
    }

    public function getSelisihAttribute(): int
    {
        if ((int) ($this->realisasi_porsi ?? 0) <= 0) {
            return 0;
        }

        return $this->realisasi_dasar - $this->target_dengan_toleransi;
    }

    public function getStatusWasteAttribute(): string
    {
        if ((int) ($this->realisasi_porsi ?? 0) <= 0) {
            return 'pending';
        }

        if ($this->selisih > 0) {
            return 'over';
        }

        if ($this->selisih < 0) {
            return 'deficit';
        }

        return 'normal';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function productionMaterials(): HasMany
    {
        return $this->hasMany(ProductionMaterial::class, 'production_id');
    }
}