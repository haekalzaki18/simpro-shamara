<?php

namespace App\Filament\Resources\Productions\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ProductionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y - H:i')
                    ->label('Tanggal Produksi')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('product.name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('quantity')
                    ->label('Hasil (Qty)')
                    ->numeric()
                    ->badge()
                    ->color('success'),
            ]);
    }
}