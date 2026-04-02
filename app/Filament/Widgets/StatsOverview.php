<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Material;
use App\Models\Product;
use App\Models\Production;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 3; // <--- TAMBAHKAN BARIS INI (Urutan ke-3)

    protected function getStats(): array

    {
        return [
            Stat::make('Macam Bahan Baku', Material::count())
                ->description('Total varian di gudang')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
                
            Stat::make('Macam Produk', Product::count())
                ->description('Varian roti siap jual')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),
                
            Stat::make('Aktivitas Produksi', Production::count())
                ->description('Riwayat produksi dapur')
                ->descriptionIcon('heroicon-m-fire')
                ->color('warning'),
        ];
    }
}