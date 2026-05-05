<?php

namespace App\Filament\Widgets;

use App\Models\Material;
use App\Models\Product;
use App\Models\Production;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Dashboardstat extends BaseWidget
{
    // Agar widget ini muncul paling atas di halaman Dashboard
    protected static ?int $sort = 1; 

    protected function getStats(): array
    {
        // Menghitung bahan baku yang stoknya kritis (misal: di bawah atau sama dengan 5)
        $bahanKritis = Material::where('stock', '<=', 5)->count();

        return [
            Stat::make('Total Bahan Baku', Material::count())
                ->description('Jumlah item di gudang')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Peringatan Stok Kritis', $bahanKritis . ' Bahan')
                ->description($bahanKritis > 0 ? 'Segera lakukan Re-stock!' : 'Stok gudang aman terkendali')
                ->descriptionIcon($bahanKritis > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-badge')
                ->color($bahanKritis > 0 ? 'danger' : 'success'),

            Stat::make('Total Varian Produk', Product::count())
                ->description('Menu siap jual')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Total Produksi', Production::count())
                ->description('Seluruh aktivitas dapur')
                ->descriptionIcon('heroicon-m-fire')
                ->color('warning'),
        ];
    }
}