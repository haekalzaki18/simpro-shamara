<?php

namespace App\Filament\Resources\Menus;

use App\Filament\Resources\Menus\Pages;
use App\Models\Material;
use App\Models\Menu;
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

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationLabel = 'Menu';

    protected static ?string $modelLabel = 'Menu';

    protected static ?string $pluralModelLabel = 'Menu';

    protected static string | \UnitEnum | null $navigationGroup = 'MASTER DATA';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Menu')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Menu')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('description')
                            ->label('Deskripsi Menu')
                            ->rows(3)
                            ->nullable(),
                    ])
                    ->columns(1),

                Section::make('Daftar Bahan Baku Menu')
                    ->description('Pilih bahan baku yang digunakan untuk membuat menu ini.')
                    ->schema([
                        Repeater::make('materialMenus')
                            ->label('Bahan Baku')
                            ->relationship()
                            ->schema([
                                Select::make('material_id')
                                    ->label('Pilih Bahan Baku')
                                    ->options(fn () => Material::query()->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateHydrated(function (Set $set, $state): void {
                                        $material = Material::find($state);

                                        $unit = $material?->unit
                                            ?? $material?->satuan
                                            ?? $material?->unit_name
                                            ?? '-';

                                        $set('unit_display', $unit);
                                    })
                                    ->afterStateUpdated(function (Set $set, $state): void {
                                        $material = Material::find($state);

                                        $unit = $material?->unit
                                            ?? $material?->satuan
                                            ?? $material?->unit_name
                                            ?? '-';

                                        $set('unit_display', $unit);
                                    })
                                    ->required(),

                                TextInput::make('unit_display')
                                    ->label('Satuan')
                                    ->disabled()
                                    ->dehydrated(false),

                                TextInput::make('quantity')
                                    ->label('Jumlah Bahan per Porsi')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                            ])
                            ->columns(3)
                            ->addActionLabel('+ Tambah Bahan Baku')
                            ->defaultItems(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Menu')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(50),

                TextColumn::make('materials.name')
                    ->label('Bahan Baku')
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
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}