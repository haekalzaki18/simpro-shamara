<?php

namespace App\Filament\Resources\CashFlows\Widgets;

use App\Models\CashFlow;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CashFlowSummary extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalPemasukan = (float) CashFlow::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (float) CashFlow::where('jenis', 'pengeluaran')->sum('nominal');
        $totalUangPerusahaan = $totalPemasukan - $totalPengeluaran;

        return [
            Stat::make('Total Uang Perusahaan', 'Rp ' . number_format($totalUangPerusahaan, 0, ',', '.'))
                ->description('Saldo saat ini')
                ->color('success'),

            Stat::make('Total Pemasukan', 'Rp ' . number_format($totalPemasukan, 0, ',', '.'))
                ->description('Dana masuk')
                ->color('info'),

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($totalPengeluaran, 0, ',', '.'))
                ->description('Dana keluar')
                ->color('danger'),
        ];
    }
}