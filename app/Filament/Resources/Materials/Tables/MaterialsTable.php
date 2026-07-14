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
                    ->label('Nama Bahan Baku')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit')
                    ->label('Satuan')
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'kg' => 'kg',
                            'liter' => 'liter',
                            'satuan' => 'satuan',
                            'pack' => 'pack',
                            default => $state ?? '-',
                        }
                    ),

                TextColumn::make('stock')
                    ->label('Stok Saat Ini')
                    ->formatStateUsing(
                        fn ($state): string => number_format(
                            (float) $state,
                            2,
                            ',',
                            '.'
                        )
                    )
                    ->sortable()
                    ->color(
                        fn ($record): string =>
                            (float) $record->stock <= (float) $record->min_stock
                                ? 'danger'
                                : 'success'
                    )
                    ->icon(
                        fn ($record): string =>
                            (float) $record->stock <= (float) $record->min_stock
                                ? 'heroicon-m-exclamation-triangle'
                                : 'heroicon-m-check-circle'
                    )
                    ->description(
                        fn ($record): string =>
                            (float) $record->stock <= (float) $record->min_stock
                                ? 'Segera restok!'
                                : 'Stok Aman'
                    ),

                TextColumn::make('min_stock')
                    ->label('Batas Aman')
                    ->formatStateUsing(
                        fn ($state): string => number_format(
                            (float) $state,
                            2,
                            ',',
                            '.'
                        )
                    )
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}