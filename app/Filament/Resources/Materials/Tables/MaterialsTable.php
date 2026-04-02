<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit')
                    ->label('Satuan'),

                // KOLOM STOK DENGAN SIHIR PERINGATAN
                TextColumn::make('stock')
                    ->label('Stok Saat Ini')
                    ->numeric()
                    ->sortable()
                    // Berubah warna merah jika stok <= min_stock
                    ->color(fn ($record) => $record->stock <= $record->min_stock ? 'danger' : 'success')
                    // Muncul ikon segitiga peringatan jika stok tipis
                    ->icon(fn ($record) => $record->stock <= $record->min_stock ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                    // Menambah teks keterangan di bawah angka
                    ->description(fn ($record) => $record->stock <= $record->min_stock ? '⚠️ Segera Re-stock!' : 'Stok Aman'),

                TextColumn::make('min_stock')
                    ->label('Batas Aman')
                    ->badge() // Membuat tampilan seperti label kecil
                    ->color('gray'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}