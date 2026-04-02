<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Bahan Baku')
                    ->required()
                    ->maxLength(255),

                TextInput::make('unit')
                    ->label('Satuan (Kg/Gram/Pack)')
                    ->placeholder('Contoh: Kg')
                    ->required(),

                TextInput::make('stock')
                    ->label('Stok Awal')
                    ->numeric()
                    ->default(0)
                    ->required(),

                // INPUT BARU: Batas Minimum untuk Alert
                TextInput::make('min_stock')
                    ->label('Batas Stok Minimum')
                    ->helperText('Jika stok di bawah angka ini, sistem akan memberi peringatan merah.')
                    ->numeric()
                    ->default(5)
                    ->required(),
            ]);
    }
}