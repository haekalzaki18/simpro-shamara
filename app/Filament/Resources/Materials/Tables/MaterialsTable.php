<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                    ->label('Satuan')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'kg' => 'KG',
                        'satuan' => 'Satuan',
                        'pack' => 'Pack',
                        default => $state ?? '-',
                    }),

                TextColumn::make('stock')
                    ->label('Stok Saat Ini')
                    ->formatStateUsing(function ($state): string {
                        $value = (float) $state;

                        return floor($value) == $value
                            ? number_format($value, 0, ',', '.')
                            : rtrim(rtrim(number_format($value, 4, ',', '.'), '0'), ',');
                    })
                    ->sortable()
                    ->color(fn ($record): string => $record->stock <= $record->min_stock
                        ? 'danger'
                        : 'success')
                    ->icon(fn ($record): string => $record->stock <= $record->min_stock
                        ? 'heroicon-m-exclamation-triangle'
                        : 'heroicon-m-check-circle')
                    ->description(fn ($record): string => $record->stock <= $record->min_stock
                        ? 'Segera Re-stock!'
                        : 'Stok Aman'),

                TextColumn::make('min_stock')
                    ->label('Batas Aman')
                    ->formatStateUsing(function ($state): string {
                        $value = (float) $state;

                        return floor($value) == $value
                            ? number_format($value, 0, ',', '.')
                            : rtrim(rtrim(number_format($value, 4, ',', '.'), '0'), ',');
                    })
                    ->badge()
                    ->color('gray'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}