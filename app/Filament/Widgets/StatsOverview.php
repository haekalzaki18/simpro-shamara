<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Material;
use App\Models\Product;
use App\Models\Production;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        return [
            Stat::make('Macam Bahan Baku', Material::count())
                ->description('Total varian di gudang')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success')
                ->chart([3, 5, 4, 6, 2, 5, Material::count()]),

            Stat::make('Macam Produk', Product::count())
                ->description('Varian roti siap jual')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning') // gold feel
                ->chart([2, 4, 3, 5, 4, 6, Product::count()]),

            Stat::make('Aktivitas Produksi', Production::count())
                ->description('Riwayat produksi dapur')
                ->descriptionIcon('heroicon-m-fire')
                ->color('success')
                ->chart([1, 3, 2, 4, 3, 5, Production::count()]),
        ];
    }
}