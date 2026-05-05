<?php

namespace App\Filament\Widgets;

use app\Models\CashFlow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CashFlowStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Menghitung total pemasukan & pengeluaran dari database
        $pemasukan = CashFlow::where('jenis', 'Pemasukan')->sum('nominal');
        $pengeluaran = CashFlow::where('jenis', 'Pengeluaran')->sum('nominal');
        
        // Menghitung Saldo Akhir (Keuangan Saat Ini)
        $saldo = $pemasukan - $pengeluaran;

        return [
            Stat::make('Total Pemasukan', 'Rp ' . number_format($pemasukan, 0, ',', '.'))
                ->description('Seluruh uang masuk')
                ->color('success'), // Kotak Hijau

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($pengeluaran, 0, ',', '.'))
                ->description('Seluruh uang keluar')
                ->color('danger'), // Kotak Merah

            Stat::make('Keuangan Saat Ini', 'Rp ' . number_format($saldo, 0, ',', '.'))
                ->description('Total saldo bersih perusahaan')
                ->color($saldo >= 0 ? 'warning' : 'danger'), // Kuning/Oranye jika plus, Merah jika minus
        ];
    }
}