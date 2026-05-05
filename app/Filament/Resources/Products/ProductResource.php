<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages;
use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Produk';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Nama Produk')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('price')
                    ->label('Harga Jual')
                    ->numeric()
                    ->required()
                    ->prefix('IDR'),
                
                \Filament\Forms\Components\Textarea::make('deskripsi')
                    ->label('Detail Isi Produk')
                    ->placeholder('Contoh: Nasi Putih, Ayam Bakar, Sambal, Lalapan, Buah')
                    ->rows(3)
                    ->columnSpanFull(),

                \Filament\Forms\Components\Repeater::make('materialProducts')
                    ->relationship('materialProducts')
                    ->schema([
                        \Filament\Forms\Components\Select::make('material_id')
                            ->label('Pilih Bahan Baku')
                            ->options(\App\Models\Material::pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload(),

                        \Filament\Forms\Components\TextInput::make('quantity')
                            ->label('Kebutuhan per Porsi')
                            ->numeric()
                            ->required()
                            ->step(0.0001),
                    ])
                    ->label('Daftar Resep Bahan Baku')
                    ->createItemButtonLabel('+ Tambah Bahan ke Resep'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable(),
                    
                \Filament\Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR'),
            ])
            ->actions([
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}