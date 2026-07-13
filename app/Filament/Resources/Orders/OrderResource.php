<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-shopping-cart';
    }

    public static function getNavigationLabel(): string
    {
        return 'Pesanan / Orders';
    }

    public static function getModelLabel(): string
    {
        return 'Pesanan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Pesanan / Orders';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'MARKET';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('nama_pemesan')
                    ->label('Nama pemesan')
                    ->required(),

                Forms\Components\TextInput::make('nomer_hp')
                    ->label('Nomor HP / WhatsApp')
                    ->tel()
                    ->maxLength(20),

                Forms\Components\TextInput::make('nomor_pesanan')
                    ->label('Nomor pesanan')
                    ->default('ORD-' . date('Ymd') . '-' . rand(100, 999))
                    ->required()
                    ->unique(ignoreRecord: true),

                Forms\Components\DatePicker::make('tanggal_acara')
                    ->label('Tanggal acara')
                    ->required(),

                Forms\Components\TextInput::make('tempat_acara')
                    ->label('Tempat acara')
                    ->required(),

                Forms\Components\TimePicker::make('jam_berangkat')
                    ->label('Jam berangkat'),

                Forms\Components\TimePicker::make('jam_acara')
                    ->label('Jam acara'),

                Forms\Components\Repeater::make('items')
                    ->label('Product / Paket Pesanan')
                    ->relationship('items')
                    ->schema([
                        Forms\Components\Select::make('menu')
                            ->label('Pilih Product / Paket')
                            ->options(fn () => Product::query()->pluck('name', 'name')->toArray())
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateHydrated(function ($state, callable $set): void {
                                $set('menu_preview', self::getMenusPreviewFromProduct($state));
                            })
                            ->afterStateUpdated(function ($state, callable $set, callable $get): void {
                                $jumlahPorsi = (float) ($get('jumlah_porsi') ?? 0);

                                $set('menu_preview', self::getMenusPreviewFromProduct($state));
                                $set('materials_used', self::getMaterialsFromProduct($state, $jumlahPorsi));
                            }),

                        Forms\Components\TextInput::make('jumlah_porsi')
                            ->label('Jumlah Pesanan / Box')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set, callable $get): void {
                                $productName = $get('menu');
                                $jumlahPorsi = (float) ($state ?? 0);

                                $set('menu_preview', self::getMenusPreviewFromProduct($productName));
                                $set('materials_used', self::getMaterialsFromProduct($productName, $jumlahPorsi));
                            })
                            ->helperText('Digunakan untuk menghitung kebutuhan bahan berdasarkan jumlah bahan per porsi.'),

                        Forms\Components\Textarea::make('menu_preview')
                            ->label('Menu dan Bahan dalam Product / Paket')
                            ->disabled()
                            ->dehydrated(false)
                            ->rows(10)
                            ->default('Pilih product / paket terlebih dahulu untuk melihat menu dan bahan.'),

                        Forms\Components\Textarea::make('detail_menu')
                            ->label('Catatan Tambahan / Detail Menu')
                            ->rows(2),

                        Forms\Components\Repeater::make('materials_used')
                            ->label('Total Bahan yang Digunakan')
                            ->schema([
                                Forms\Components\Hidden::make('material_id'),

                                Forms\Components\TextInput::make('material_name')
                                    ->label('Nama Bahan')
                                    ->readOnly()
                                    ->required(),

                                Forms\Components\TextInput::make('material_unit')
                                    ->label('Satuan')
                                    ->readOnly()
                                    ->required(),

                                Forms\Components\TextInput::make('quantity_used')
                                    ->label('Total Digunakan')
                                    ->numeric()
                                    ->required()
                                    ->minValue(0.0001)
                                    ->step(0.0001)
                                    ->helperText('Nilai otomatis dari bahan per porsi × jumlah pesanan. Masih bisa disesuaikan jika diperlukan.'),
                            ])
                            ->columns(3)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->addActionLabel('+ Tambah Product / Paket Lain'),
            ]);
    }

    private static function getMenusPreviewFromProduct(?string $productName): string
    {
        if (empty($productName)) {
            return 'Pilih product / paket terlebih dahulu untuk melihat menu dan bahan.';
        }

        $product = Product::query()
            ->where('name', $productName)
            ->with('menus.materials')
            ->first();

        if (! $product) {
            return 'Product / paket tidak ditemukan.';
        }

        if ($product->menus->isEmpty()) {
            return 'Belum ada menu yang terhubung dengan product / paket ini.';
        }

        return $product->menus
            ->values()
            ->map(function ($menu, $index) {
                $title = 'Menu ' . ($index + 1) . ': ' . $menu->name;

                if ($menu->materials->isEmpty()) {
                    return $title . "\n- Belum ada bahan baku pada menu ini.";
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

                return $title . "\n" . $materials;
            })
            ->implode("\n\n");
    }

    private static function getMaterialsFromProduct(?string $productName, float $jumlahPorsi = 0): array
    {
        if (empty($productName)) {
            return [];
        }

        $product = Product::query()
            ->where('name', $productName)
            ->with('menus.materials')
            ->first();

        if (! $product) {
            return [];
        }

        $materials = [];

        foreach ($product->menus as $menu) {
            foreach ($menu->materials as $material) {
                $materialId = $material->id;

                $quantityPerPorsi = (float) ($material->pivot->quantity ?? 0);

                $quantityUsed = $jumlahPorsi > 0
                    ? $quantityPerPorsi * $jumlahPorsi
                    : $quantityPerPorsi;

                $quantityUsed = round($quantityUsed, 4);

                $unit = $material->unit
                    ?? $material->satuan
                    ?? $material->unit_name
                    ?? '-';

                if (! isset($materials[$materialId])) {
                    $materials[$materialId] = [
                        'material_id'   => $materialId,
                        'material_name' => $material->name ?? '-',
                        'material_unit' => $unit,
                        'quantity_used' => 0,
                    ];
                }

                $materials[$materialId]['quantity_used'] = round(
                    $materials[$materialId]['quantity_used'] + $quantityUsed,
                    4
                );
            }
        }

        return array_values($materials);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_pesanan')
                    ->label('Nomor Pesanan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_pemesan')
                    ->label('Nama Pemesan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_acara')
                    ->label('Tanggal Acara')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('edit_data')
                    ->label('Edit')
                    ->default('📝 Edit')
                    ->url(fn (Order $record) => Pages\EditOrder::getUrl(['record' => $record])),

                Tables\Columns\TextColumn::make('cetak_dokumen')
                    ->label('Cetak')
                    ->default('🖨️ Print')
                    ->badge()
                    ->color('success')
                    ->url(fn (Order $record) => route('order.print', $record))
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('proses_dapur')
                    ->label('Proses')
                    ->default('🔥 Kirim Dapur')
                    ->badge()
                    ->color('warning')
                    ->url(fn (Order $record) => route('order.kirim_dapur', $record)),
            ])
            ->actions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}