<?php

namespace App\Filament\Resources\Productions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use App\Models\Material;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Str;
use Filament\Notifications\Notification;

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
                    ->options(
                        Order::whereIn('status', ['on_going', 'dalam_proses'])
                            ->get()
                            ->mapWithKeys(fn ($o) => [$o->id => $o->nomor_pesanan . ' - ' . $o->nama_pemesan])
                    )
                    ->searchable()
                    ->nullable()
                    ->placeholder('Pilih pesanan jika ada'),

                Select::make('product_id')
                    ->label('Produk yang Dihasilkan')
                    ->relationship('product', 'name')
                    ->required()
                    ->live()
                    ->afterStateHydrated(function ($set, $get, $state, $record) {
                        if ($state) {
                            $product = Product::with('materialProducts')->find($state);
                            if ($product) {
                                $set('deskripsi_produk', $product->deskripsi);
                                if ($record && !$record->productionMaterials()->exists()) {
                                    $qtyProd = (float)($record->quantity_product ?? 1);
                                    $resep = [];
                                    foreach ($product->materialProducts as $item) {
                                        $resep[(string) Str::uuid()] = [
                                            'material_id' => $item->material_id,
                                            'quantity' => $item->quantity * $qtyProd,
                                        ];
                                    }
                                    $set('productionMaterials', $resep);
                                }
                            }
                        }
                    })
                    ->afterStateUpdated(function ($set, $get, $state) {
                        $product = Product::with('materialProducts')->find($state);
                        if ($product) {
                            $set('deskripsi_produk', $product->deskripsi);
                            if ($product->materialProducts->isEmpty()) {
                                Notification::make()
                                    ->danger()
                                    ->title('Resep Kosong!')
                                    ->body("Master data untuk produk {$product->name} belum memiliki daftar bahan baku.")
                                    ->send();
                                $set('productionMaterials', []);
                            } else {
                                $qtyProd = (float)($get('quantity_product') ?? 1);
                                $resep = [];
                                foreach ($product->materialProducts as $item) {
                                    $resep[(string) Str::uuid()] = [
                                        'material_id' => $item->material_id,
                                        'quantity' => $item->quantity * $qtyProd,
                                    ];
                                }
                                $set('productionMaterials', $resep);
                                Notification::make()
                                    ->success()
                                    ->title('Resep Otomatis Berhasil Ditarik!')
                                    ->send();
                            }
                        }
                    }),

                TextInput::make('quantity_product')
                    ->label('Jumlah Produk Jadi')
                    ->numeric()
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($set, $get, $state) {
                        $productId = $get('product_id');
                        if ($productId) {
                            $product = Product::with('materialProducts')->find($productId);
                            if ($product && $product->materialProducts->isNotEmpty()) {
                                $qtyProd = (float)($state ?? 1);
                                $resep = [];
                                foreach ($product->materialProducts as $item) {
                                    $resep[(string) Str::uuid()] = [
                                        'material_id' => $item->material_id,
                                        'quantity' => $item->quantity * $qtyProd,
                                    ];
                                }
                                $set('productionMaterials', $resep);
                            }
                        }
                    }),

                Textarea::make('deskripsi_produk')
                    ->label('Detail Isi Produk (Info Dapur)')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),

                Section::make('🎯 Target & Realisasi Porsi')
                    ->description('Isi bagian ini untuk memantau food waste harian.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('target_porsi')
                            ->label('Target Porsi (dari Pesanan)')
                            ->numeric()
                            ->required()
                            ->suffix('porsi')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($set, $get, $state) {
                                $toleransi = (float)($get('toleransi_persen') ?? 2);
                                $target = (float)($state ?? 0);
                                $set('preview_target', (int) round($target * (1 + $toleransi / 100)));
                            }),

                        TextInput::make('toleransi_persen')
                            ->label('Toleransi Cadangan (%)')
                            ->numeric()
                            ->default(2)
                            ->suffix('%')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($set, $get, $state) {
                                $toleransi = (float)($state ?? 2);
                                $target = (float)($get('target_porsi') ?? 0);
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
                            ->helperText('Diisi oleh Kepala Dapur setelah masak selesai.')
                            ->columnSpan(2),

                        Textarea::make('catatan_waste')
                            ->label('Catatan (opsional)')
                            ->placeholder('Contoh: Ayam gosong 5 porsi, nasi kurang matang...')
                            ->columnSpan(3),
                    ]),

                Repeater::make('productionMaterials')
                    ->label('Bahan Baku yang Digunakan')
                    ->relationship('productionMaterials')
                    ->schema([
                        Select::make('material_id')
                            ->label('Pilih Bahan')
                            ->options(Material::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->live(),
                        TextInput::make('quantity')
                            ->label('Jumlah Terpakai')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(2)
                    ->addActionLabel('Tambahkan Bahan Lain'),
            ]);
    }
}
