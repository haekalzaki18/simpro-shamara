<?php

namespace App\Filament\Resources\Productions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use App\Models\Material;

class ProductionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('production_date')
                    ->label('Tanggal Produksi')
                    ->default(now())
                    ->required(),

                Select::make('product_id')
                    ->label('Produk yang Dihasilkan')
                    ->relationship('product', 'name')
                    ->required(),

                TextInput::make('quantity_product')
                    ->label('Jumlah Produk Jadi')
                    ->numeric()
                    ->required(),

                // Komponen Repeater langsung kita panggil tanpa Section
                Repeater::make('materials')
                    ->label('Bahan Baku yang Digunakan')
                    ->schema([
                        Select::make('material_id')
                            ->label('Pilih Bahan')
                            ->options(Material::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        TextInput::make('quantity')
                            ->label('Jumlah Terpakai')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(2)
                    ->addActionLabel('Tambahkan Bahan Lain')
                    ->required(),
            ]);
    }
}