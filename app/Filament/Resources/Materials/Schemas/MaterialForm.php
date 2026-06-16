<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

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

                Select::make('unit')
                    ->label('Satuan')
                    ->options([
                        'kg' => 'KG',
                        'satuan' => 'Satuan',
                        'pack' => 'Pack',
                    ])
                    ->placeholder('Pilih Satuan')
                    ->required()
                    ->native(false),

                TextInput::make('stock')
                    ->label('Stok Awal')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('min_stock')
                    ->label('Batas Stok Minimum')
                    ->helperText('Jika stok di bawah atau sama dengan batas ini, sistem akan memberi peringatan.')
                    ->numeric()
                    ->default(5)
                    ->required(),
            ]);
    }
}