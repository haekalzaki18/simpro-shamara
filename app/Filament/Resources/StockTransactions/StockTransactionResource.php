<?php

namespace App\Filament\Resources\StockTransactions;

use App\Models\StockTransaction;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Tables;
// KITA UBAH FORM MENJADI SCHEMA DI SINI
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;

class StockTransactionResource extends Resource
{
    protected static ?string $model = StockTransaction::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    // KITA UBAH PARAMETERNYA MENJADI SCHEMA
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([ // UBAH ->schema MENGGUNAKAN ->components
                Forms\Components\Select::make('material_id')
                    ->relationship('material', 'name')
                    ->required()
                    ->label('Bahan Baku'),
                    
                Forms\Components\Select::make('type')
                    ->options([
                        'masuk' => 'Barang Masuk (+)',
                        'keluar' => 'Barang Keluar (-)',
                    ])
                    ->required()
                    ->label('Jenis Transaksi'),
                    
                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->label('Jumlah'),
                    
                Forms\Components\TextInput::make('keterangan')
                    ->label('Keterangan / Referensi (Opsional)')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y - H:i')
                    ->label('Tanggal')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('material.name')
                    ->label('Bahan Baku')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'masuk' => 'success',
                        'keluar' => 'danger',
                        default => 'gray',
                    })
                    ->label('Jenis'),
                    
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->label('Jumlah'),
                    
                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan'),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                // Kita kosongkan agar tidak ada tombol Edit/Delete/View
                // Ini untuk menjaga keamanan data riwayat gudang!
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockTransactions::route('/'),
            'create' => Pages\CreateStockTransaction::route('/create'),
            'edit' => Pages\EditStockTransaction::route('/{record}/edit'),
        ];
    }
}