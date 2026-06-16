<?php

namespace App\Filament\Resources\Materials\Pages;

use App\Models\Material;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Materials\MaterialResource; 

use Filament\Actions\ExportAction;
use App\Filament\Exports\MaterialExporter;
// 1. TAMBAHKAN BARIS INI: Untuk memanggil kamus format export
use Filament\Actions\Exports\Enums\ExportFormat; 

class ListMaterials extends ListRecords
{
    protected ?string $pollingInterval = '5s';
    protected static string $resource = MaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(MaterialExporter::class)
                // 2. SIHIRNYA DI SINI: Paksa sistem untuk mengunduh Excel (.xlsx)
                ->formats([
                    ExportFormat::Xlsx,
                ])
                ->label('Export Laporan')
                ->color('success')
                ->icon('heroicon-m-arrow-down-tray'),
                
            Actions\CreateAction::make(),
        ];
    }

    public function mount(): void
    {
        parent::mount();

        $lowStockMaterials = Material::whereRaw('stock <= min_stock')->get();

        if ($lowStockMaterials->count() > 0) {
            $listNames = $lowStockMaterials->pluck('name')->join(', ');

            Notification::make()
                ->title('PERINGATAN: Stok Bahan Menipis!')
                ->body("Bahan berikut hampir habis: **{$listNames}**. Segera lakukan pemesanan ulang!")
                ->danger()
                ->icon('heroicon-m-exclamation-triangle')
                ->persistent()
                ->send(); // Langsung send() saja, tidak perlu tombol actions
        }
    }
}