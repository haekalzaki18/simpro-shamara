<?php

namespace App\Filament\Resources\Productions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use App\Models\Material;
use App\Models\Product;
use Illuminate\Support\Str;
use Filament\Notifications\Notification; // AMUNISI RADAR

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
                            
                            // RADAR PENDETEKSI RESEP
                            if ($product->materialProducts->isEmpty()) {
                                // Jika resep kosong, tembakkan peringatan merah!
                                Notification::make()
                                    ->danger()
                                    ->title('Resep Kosong!')
                                    ->body("Master data untuk produk {$product->name} belum memiliki daftar bahan baku.")
                                    ->send();
                                
                                $set('productionMaterials', []);
                            } else {
                                // Jika resep ada, tarik dan tembakkan notifikasi hijau!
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