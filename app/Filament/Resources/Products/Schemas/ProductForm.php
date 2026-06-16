<?php

namespace App\Filament\Resources\Products\Schemas; // Namespace harus 'Products'

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;

class ProductForm // NAMA CLASS HARUS 'ProductForm'
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required(),

                TextInput::make('price')
                    ->label('Harga Jual')
                    ->numeric()
                    ->required()
                    ->prefix('IDR'),
                
                Textarea::make('deskripsi')
                    ->label('Detail Isi Produk')
                    ->placeholder('Contoh: Nasi Putih, Ayam Bakar, Sambal, Lalapan, Buah')
                    ->rows(3)
                    ->columnSpanFull(),

                Repeater::make('materialProducts')
                    ->relationship('materialProducts')
                    ->schema([
                        Select::make('material_id')
                            ->label('Pilih Bahan Baku')
                            ->options(\App\Models\Material::pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload(),

                        TextInput::make('quantity')
                            ->label('Kebutuhan per Porsi')
                            ->numeric()
                            ->required()
                            ->step(0.0001),
                    ])
                    ->label('Daftar Resep Bahan Baku')
                    ->createItemButtonLabel('+ Tambah Bahan ke Resep'),
            ]);
    }
}