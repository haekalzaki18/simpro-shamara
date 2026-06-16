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

    public static function getNavigationGroup(): ?string
    {
        return 'Market';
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
                    ->label('Items')
                    ->relationship('items')
                    ->schema([
                        Forms\Components\Select::make('menu')
                            ->label('Pilih Menu')
                            ->options(fn () => Product::pluck('name', 'name')->toArray())
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set): void {
                                $product = Product::where('name', $state)
                                    ->with('materialProducts.material')
                                    ->first();

                                if (! $product) {
                                    $set('materials_used', []);

                                    return;
                                }

                                $materials = $product->materialProducts
                                    ->map(function ($materialProduct): array {
                                        return [
                                            'material_id'   => $materialProduct->material_id,
                                            'material_name' => $materialProduct->material?->name ?? '-',
                                            'material_unit' => $materialProduct->material?->unit ?? '-',
                                            'quantity_used' => null,
                                        ];
                                    })
                                    ->values()
                                    ->toArray();

                                $set('materials_used', $materials);
                            }),

                        Forms\Components\TextInput::make('jumlah_porsi')
                            ->label('Jumlah Pesanan / Box')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->helperText('Hanya sebagai informasi jumlah pesanan, bukan perhitungan pemotongan stok.'),

                        Forms\Components\Textarea::make('detail_menu')
                            ->label('Catatan Tambahan / Detail Menu')
                            ->rows(2)
                            ->columnSpanFull(),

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
                                    ->helperText('Isi jumlah sesuai satuan bahan yang tertera.'),
                            ])
                            ->columns(3)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->addActionLabel('+ Tambah Menu Lain'),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_pesanan')
                    ->label('Nomor pesanan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_pemesan')
                    ->label('Nama pemesan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_acara')
                    ->label('Tanggal acara')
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