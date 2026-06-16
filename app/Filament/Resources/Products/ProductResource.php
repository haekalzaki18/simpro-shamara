<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages;
use App\Models\Material;
use App\Models\Product;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Product';

    protected static ?string $modelLabel = 'Product';

    protected static ?string $pluralModelLabel = 'Product';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Product')
                    ->required(),

                TextInput::make('price')
                    ->label('Harga Jual')
                    ->numeric()
                    ->required()
                    ->prefix('IDR'),

                Textarea::make('deskripsi')
                    ->label('Detail Isi Product')
                    ->placeholder('Contoh: Nasi Putih, Ayam Bakar, Sambal, Lalapan, Buah')
                    ->rows(3)
                    ->columnSpanFull(),

                Repeater::make('materialProducts')
                    ->relationship('materialProducts')
                    ->schema([
                        Select::make('material_id')
                            ->label('Pilih Bahan Baku')
                            ->options(Material::pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                        Hidden::make('quantity')
                            ->default(0),
                    ])
                    ->label('Daftar Bahan Baku Product')
                    ->addActionLabel('+ Tambah Bahan Baku'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Product')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Harga Jual')
                    ->money('IDR')
                    ->sortable(),
            ])
            ->actions([]);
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