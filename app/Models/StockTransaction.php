<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class StockTransaction extends Model
{
    use HasFactory;

    /**
     * Membebaskan semua field agar dapat diisi menggunakan mass assignment.
     */
    protected $guarded = [];

    /**
     * Menjaga jumlah transaksi stok tetap menggunakan empat angka desimal.
     *
     * Contoh:
     * 2.3000 kg
     * 0.5000 liter
     * 0.0500 kg
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
        ];
    }

    /**
     * Setiap transaksi stok dimiliki oleh satu Material.
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Menjalankan validasi dan perubahan stok otomatis
     * ketika transaksi stok dibuat menggunakan model Eloquent.
     */
    protected static function booted(): void
    {
        /**
         * Validasi dilakukan sebelum transaksi stok disimpan.
         */
        static::creating(function (StockTransaction $transaction): void {
            $quantity = (float) $transaction->quantity;

            /**
             * Jumlah transaksi harus lebih besar dari nol.
             */
            if ($quantity <= 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah transaksi stok harus lebih besar dari nol.',
                ]);
            }

            /**
             * Jenis transaksi hanya boleh masuk atau keluar.
             */
            if (! in_array($transaction->type, ['masuk', 'keluar'], true)) {
                throw ValidationException::withMessages([
                    'type' => 'Jenis transaksi stok harus berupa masuk atau keluar.',
                ]);
            }

            $material = Material::query()
                ->find($transaction->material_id);

            /**
             * Material harus tersedia pada database.
             */
            if (! $material) {
                throw ValidationException::withMessages([
                    'material_id' => 'Data bahan baku tidak ditemukan.',
                ]);
            }

            /**
             * Transaksi keluar tidak boleh membuat stok menjadi negatif.
             */
            if (
                $transaction->type === 'keluar'
                && (float) $material->stock < $quantity
            ) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Stok {$material->name} tidak mencukupi. "
                        . "Tersedia {$material->stock} {$material->unit}, "
                        . "sedangkan jumlah yang akan dikeluarkan "
                        . "{$quantity} {$material->unit}.",
                ]);
            }
        });

        /**
         * Perubahan stok dijalankan setelah transaksi berhasil disimpan.
         */
        static::created(function (StockTransaction $transaction): void {
            $material = $transaction->material;

            if (! $material) {
                return;
            }

            $quantity = (float) $transaction->quantity;

            /**
             * Transaksi masuk menambah jumlah stok.
             */
            if ($transaction->type === 'masuk') {
                $material->increment('stock', $quantity);

                return;
            }

            /**
             * Transaksi keluar mengurangi jumlah stok.
             */
            if ($transaction->type === 'keluar') {
                $material->decrement('stock', $quantity);
            }
        });
    }
}