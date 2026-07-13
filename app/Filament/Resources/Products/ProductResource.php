<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages;
use App\Models\Menu;
use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Product';

    protected static ?string $modelLabel = 'Product';

    protected static ?string $pluralModelLabel = 'Product';

    protected static string | \UnitEnum | null $navigationGroup = 'MASTER DATA';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Product')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Product')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('price')
                            ->label('Harga Jual')
                            ->prefix('IDR')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Daftar Menu Product')
                    ->description('Pilih menu yang menjadi isi dari product atau paket ini.')
                    ->schema([
                        Repeater::make('menuProducts')
                            ->label('Menu Product')
                            ->relationship()
                            ->schema([
                                Select::make('menu_id')
                                    ->label('Pilih Menu')
                                    ->options(fn () => Menu::query()->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateHydrated(function (Set $set, $state): void {
                                        $set('materials_preview', self::buildMaterialsPreview($state));
                                    })
                                    ->afterStateUpdated(function (Set $set, $state): void {
                                        $set('materials_preview', self::buildMaterialsPreview($state));
                                    })
                                    ->required(),

                                Textarea::make('materials_preview')
                                    ->label('Bahan Baku dari Menu')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->rows(7)
                                    ->afterStateHydrated(function (Set $set, callable $get): void {
                                        $menuId = $get('menu_id');

                                        $set('materials_preview', self::buildMaterialsPreview($menuId));
                                    })
                                    ->default('Pilih menu terlebih dahulu untuk melihat bahan baku.'),
                            ])
                            ->columns(1)
                            ->addActionLabel('+ Tambah Menu')
                            ->defaultItems(0),
                    ]),
            ]);
    }

    private static function buildMaterialsPreview($menuId): string
    {
        if (empty($menuId)) {
            return 'Pilih menu terlebih dahulu untuk melihat bahan baku.';
        }

        $menu = Menu::query()
            ->with('materials')
            ->find($menuId);

        if (! $menu) {
            return 'Menu tidak ditemukan.';
        }

        if ($menu->materials->isEmpty()) {
            return $menu->name . ":\n- Belum ada bahan baku pada menu ini.";
        }

        $materials = $menu->materials
            ->map(function ($material) {
                $quantity = (float) ($material->pivot->quantity ?? 0);
                $quantity = rtrim(rtrim(number_format($quantity, 4, '.', ''), '0'), '.');

                $unit = $material->unit
                    ?? $material->satuan
                    ?? $material->unit_name
                    ?? '-';

                return '- ' . $material->name . ' : ' . $quantity . ' ' . $unit . ' per porsi';
            })
            ->implode("\n");

        return $menu->name . ":\n" . $materials;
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

                TextColumn::make('menus.name')
                    ->label('Menu')
                    ->badge()
                    ->separator(','),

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

    public static function getRelations(): array
    {
        return [];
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