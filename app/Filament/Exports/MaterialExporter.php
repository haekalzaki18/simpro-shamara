<?php

namespace App\Filament\Exports;

use App\Models\Material;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class MaterialExporter extends Exporter
{
    protected static ?string $model = Material::class;

    public static function getColumns(): array
    {
        return [
            // Daftarkan semua kolom yang ingin dimunculkan di Excel/CSV
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('name')->label('Nama Bahan Baku'),
            ExportColumn::make('unit')->label('Satuan'),
            ExportColumn::make('stock')->label('Stok Saat Ini'),
            ExportColumn::make('min_stock')->label('Batas Aman'),
            ExportColumn::make('created_at')->label('Tanggal Dibuat'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Laporan bahan baku Anda telah selesai diexport dan berisi ' . number_format($export->successful_rows) . ' baris.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diexport.';
        }

        return $body;
    }
}