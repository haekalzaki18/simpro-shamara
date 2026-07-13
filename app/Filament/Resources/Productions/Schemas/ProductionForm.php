<?php

namespace App\Filament\Resources\Productions\Schemas;

use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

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

                Select::make('order_id')
                    ->label('Pesanan Terkait (Opsional)')
                    ->relationship('order', 'nomor_pesanan')
                    ->getOptionLabelFromRecordUsing(function (Order $record): string {
                        return $record->nomor_pesanan . ' - ' . $record->nama_pemesan;
                    })
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->placeholder('Pilih pesanan jika ada'),

                Select::make('product_id')
                    ->label('Produk yang Dihasilkan')
                    ->relationship('product', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateHydrated(function (callable $set, callable $get, $state, $record): void {
                        if (! $state) {
                            return;
                        }

                        $product = Product::with('menus.materials')->find($state);

                        if (! $product) {
                            return;
                        }

                        $set('deskripsi_produk', self::buildProductDescription($product));

                        if ($record && ! $record->productionMaterials()->exists()) {
                            $qtyProd = (float) ($record->quantity_product ?? 1);
                            $set('productionMaterials', self::buildProductionMaterials($product, $qtyProd));
                        }

                        if ($record) {
                            $target = (float) ($record->target_porsi ?? $record->quantity_product ?? 0);
                            $toleransi = (float) ($record->toleransi_persen ?? 0);
                            $set('preview_target', (int) round($target * (1 + $toleransi / 100)));
                        }
                    })
                    ->afterStateUpdated(function (callable $set, callable $get, $state): void {
                        $product = Product::with('menus.materials')->find($state);

                        if (! $product) {
                            $set('deskripsi_produk', null);
                            $set('productionMaterials', []);
                            return;
                        }

                        $set('deskripsi_produk', self::buildProductDescription($product));

                        if ($product->menus->isEmpty()) {
                            Notification::make()
                                ->danger()
                                ->title('Menu Product Kosong')
                                ->body("Product {$product->name} belum memiliki daftar menu.")
                                ->send();

                            $set('productionMaterials', []);
                            return;
                        }

                        $qtyProd = (float) ($get('quantity_product') ?? 1);
                        $set('productionMaterials', self::buildProductionMaterials($product, $qtyProd));

                        Notification::make()
                            ->success()
                            ->title('Bahan produksi berhasil ditarik dari menu product')
                            ->send();
                    }),

                TextInput::make('quantity_product')
                    ->label('Jumlah Produk Jadi')
                    ->numeric()
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (callable $set, callable $get, $state): void {
                        $productId = $get('product_id');

                        if (! $productId) {
                            return;
                        }

                        $product = Product::with('menus.materials')->find($productId);

                        if (! $product) {
                            return;
                        }

                        $qtyProd = (float) ($state ?? 1);
                        $set('productionMaterials', self::buildProductionMaterials($product, $qtyProd));

                        $target = (float) ($get('target_porsi') ?? $qtyProd);
                        $toleransi = (float) ($get('toleransi_persen') ?? 0);
                        $set('preview_target', (int) round($target * (1 + $toleransi / 100)));
                    }),

                Textarea::make('deskripsi_produk')
                    ->label('Detail Isi Produk (Info Dapur)')
                    ->disabled()
                    ->dehydrated(false)
                    ->rows(8)
                    ->columnSpanFull(),

                Section::make('🎯 Target & Realisasi Porsi')
                    ->description('Isi bagian ini untuk memantau hasil produksi dan potensi food waste.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('target_porsi')
                            ->label('Target Porsi (dari Pesanan)')
                            ->numeric()
                            ->required()
                            ->suffix('porsi')
                            ->live(onBlur: true)
                            ->afterStateHydrated(function (callable $set, callable $get, $state, $record): void {
                                if ($record && empty($state)) {
                                    $target = (int) ($record->quantity_product ?? 0);
                                    $set('target_porsi', $target);
                                }

                                $target = (float) ($state ?? $record?->quantity_product ?? 0);
                                $toleransi = (float) ($get('toleransi_persen') ?? 0);

                                $set('preview_target', (int) round($target * (1 + $toleransi / 100)));
                            })
                            ->afterStateUpdated(function (callable $set, callable $get, $state): void {
                                $toleransi = (float) ($get('toleransi_persen') ?? 0);
                                $target = (float) ($state ?? 0);

                                $set('preview_target', (int) round($target * (1 + $toleransi / 100)));
                            }),

                        TextInput::make('toleransi_persen')
                            ->label('Toleransi Cadangan (%)')
                            ->numeric()
                            ->default(0)
                            ->suffix('%')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (callable $set, callable $get, $state): void {
                                $toleransi = (float) ($state ?? 0);
                                $target = (float) ($get('target_porsi') ?? 0);

                                $set('preview_target', (int) round($target * (1 + $toleransi / 100)));
                            }),

                        TextInput::make('preview_target')
                            ->label('Target + Toleransi (Final)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->suffix('porsi')
                            ->helperText('Ini acuan memasak untuk dapur.'),

                        TextInput::make('realisasi_porsi')
                            ->label('Realisasi Porsi (Hasil Nyata)')
                            ->numeric()
                            ->nullable()
                            ->suffix('porsi')
                            ->helperText('Diisi oleh kepala dapur setelah produksi selesai.')
                            ->columnSpan(2),

                        Textarea::make('catatan_waste')
                            ->label('Catatan (Opsional)')
                            ->placeholder('Contoh: Ayam gosong 2 porsi, nasi kurang matang, atau produksi sesuai target.')
                            ->columnSpan(3),
                    ]),

                Repeater::make('productionMaterials')
                    ->label('Bahan Baku yang Digunakan')
                    ->relationship('productionMaterials')
                    ->schema([
                        Select::make('material_id')
                            ->label('Pilih Bahan')
                            ->options(fn () => Material::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload(),

                        TextInput::make('quantity')
                            ->label('Jumlah Terpakai')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(2)
                    ->addActionLabel('Tambahkan Bahan Lain')
                    ->columnSpanFull(),
            ]);
    }

    private static function buildProductDescription(Product $product): string
    {
        $product->loadMissing('menus.materials');

        if ($product->menus->isEmpty()) {
            return 'Product ini belum memiliki menu.';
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

    private static function buildProductionMaterials(Product $product, float $qtyProd): array
    {
        $product->loadMissing('menus.materials');

        $materials = [];

        foreach ($product->menus as $menu) {
            foreach ($menu->materials as $material) {
                $materialId = $material->id;
                $quantityPerPorsi = (float) ($material->pivot->quantity ?? 0);
                $totalQuantity = round($quantityPerPorsi * $qtyProd, 4);

                if (! isset($materials[$materialId])) {
                    $materials[$materialId] = [
                        'material_id' => $materialId,
                        'quantity' => 0,
                    ];
                }

                $materials[$materialId]['quantity'] = round(
                    $materials[$materialId]['quantity'] + $totalQuantity,
                    4
                );
            }
        }

        return collect($materials)
            ->mapWithKeys(fn ($item) => [(string) Str::uuid() => $item])
            ->toArray();
    }
}