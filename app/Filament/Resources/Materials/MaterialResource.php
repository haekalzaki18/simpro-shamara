<?php

namespace App\Filament\Resources\Materials;

use App\Filament\Resources\Materials\Pages;
use App\Models\Material;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaterialResource extends Resource
{
    protected static ?string $model = Material::class;

    protected static string | \BackedEnum | null $navigationIcon =
        'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Materials';

    protected static ?string $modelLabel = 'Material';

    protected static ?string $pluralModelLabel = 'Materials';

    protected static string | \UnitEnum | null $navigationGroup =
        'MASTER DATA';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Bahan Baku')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Bahan Baku')
                            ->required()
                            ->maxLength(255),

                        Select::make('unit')
                            ->label('Satuan')
                            ->placeholder('Pilih Satuan')
                            ->options([
                                'kg' => 'kg',
                                'gram' => 'gram',
                                'ons' => 'ons',
                                'ton' => 'ton',

                                'liter' => 'liter',
                                'ml' => 'ml',

                                'satuan' => 'satuan',
                                'pcs' => 'pcs',
                                'buah' => 'buah',
                                'butir' => 'butir',
                                'lembar' => 'lembar',
                                'batang' => 'batang',
                                'ikat' => 'ikat',
                                'ekor' => 'ekor',
                                'potong' => 'potong',
                                'porsi' => 'porsi',

                                'pack' => 'pack',
                                'box' => 'box',
                                'dus' => 'dus',
                                'karton' => 'karton',
                                'bungkus' => 'bungkus',
                                'sachet' => 'sachet',
                                'botol' => 'botol',
                                'kaleng' => 'kaleng',
                                'cup' => 'cup',
                                'tray' => 'tray',
                                'karung' => 'karung',
                                'plastik' => 'plastik',
                            ])
                            ->searchable()
                            ->required(),

                        TextInput::make('stock')
                            ->label('Stok Awal')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->minValue(0)
                            ->step(0.0001),

                        TextInput::make('min_stock')
                            ->label('Batas Aman / Minimum Stok')
                            ->numeric()
                            ->default(5)
                            ->required()
                            ->minValue(0)
                            ->step(0.0001),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Bahan Baku')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit')
                    ->label('Satuan')
                    ->badge()
                    ->sortable(),

                TextColumn::make('stock')
                    ->label('Stok')
                    ->formatStateUsing(
                        fn ($state): string => number_format(
                            (float) $state,
                            2,
                            ',',
                            '.'
                        )
                    )
                    ->sortable(),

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
                    ->sortable(),

                TextColumn::make('status_stock')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(function (Material $record): string {
                        $stock = (float) ($record->stock ?? 0);
                        $minStock = (float) ($record->min_stock ?? 0);

                        return $stock <= $minStock
                            ? 'Segera Re-stock'
                            : 'Stok Aman';
                    })
                    ->color(function (Material $record): string {
                        $stock = (float) ($record->stock ?? 0);
                        $minStock = (float) ($record->min_stock ?? 0);

                        return $stock <= $minStock
                            ? 'danger'
                            : 'success';
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMaterials::route('/'),
            'create' => Pages\CreateMaterial::route('/create'),
            'edit' => Pages\EditMaterial::route('/{record}/edit'),
        ];
    }
}