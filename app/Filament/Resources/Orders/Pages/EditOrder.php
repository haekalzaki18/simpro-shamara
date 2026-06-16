<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Material;
use App\Models\Production;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function afterSave(): void
    {
        $order = $this->record->fresh();

        /*
         * Jika order belum pernah dikirim ke dapur,
         * cukup simpan perubahan seperti biasa.
         */
        if ($order->status === 'on_going') {
            return;
        }

        $productions = Production::query()
            ->with('productionMaterials')
            ->where('order_id', $order->id)
            ->get();

        /*
         * Jika production lama tidak ditemukan atau rincian bahan kosong,
         * jangan mengizinkan kirim ulang karena stok lama tidak dapat
         * dikembalikan secara aman.
         */
        if (
            $productions->isEmpty() ||
            $productions->every(fn (Production $production): bool => $production->productionMaterials->isEmpty())
        ) {
            Notification::make()
                ->title('Order tersimpan, tetapi belum dapat dikirim ulang')
                ->body('Riwayat pemakaian bahan lama tidak ditemukan. Gunakan order baru untuk pengujian alur kirim ulang.')
                ->warning()
                ->persistent()
                ->send();

            return;
        }

        DB::transaction(function () use ($order, $productions): void {
            foreach ($productions as $production) {
                foreach ($production->productionMaterials as $productionMaterial) {
                    $quantity = (float) $productionMaterial->quantity;

                    if ($quantity <= 0) {
                        continue;
                    }

                    $material = Material::query()
                        ->lockForUpdate()
                        ->findOrFail($productionMaterial->material_id);

                    DB::table('materials')
                        ->where('id', $material->id)
                        ->increment('stock', $quantity);

                    DB::table('stock_transactions')->insert([
                        'material_id' => $material->id,
                        'type'        => 'masuk',
                        'quantity'    => $quantity,
                        'keterangan'  => "Revisi Order {$order->nomor_pesanan}: pengembalian pemakaian sebelumnya",
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }

                $production->productionMaterials()->delete();
                $production->delete();
            }

            $order->update([
                'status' => 'on_going',
            ]);
        });

        Notification::make()
            ->title('Order berhasil diperbarui')
            ->body('Stok pemakaian lama telah dikembalikan. Order dapat dikirim ke dapur kembali.')
            ->success()
            ->persistent()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}