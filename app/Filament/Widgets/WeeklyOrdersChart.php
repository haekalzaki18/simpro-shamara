<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class WeeklyOrdersChart extends ChartWidget
{
    protected ?string $heading = 'TOTAL PESANAN MINGGUAN';
    
    // 1.1 agar diprioritaskan di posisi paling kiri
    protected static ?int $sort = 1; 

    // Ukuran 1 agar memakan setengah layar
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Meal Box',
                    'data' => [250, 400, 150, 120, 500, 300, 500],
                    'backgroundColor' => '#fde68a', 
                ],
                [
                    'label' => 'Snack Box',
                    'data' => [100, 350, 500, 450, 700, 650, 1000],
                    'backgroundColor' => '#064e3b', 
                ],
            ],
            'labels' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}