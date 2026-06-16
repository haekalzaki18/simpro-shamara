<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class WeeklyOrdersChart extends ChartWidget
{
    protected ?string $heading = 'TOTAL PESANAN MINGGUAN';
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label'           => 'Meal Box',
                    'data'            => [250, 400, 150, 120, 500, 300, 500],
                    'backgroundColor' => 'rgba(201, 168, 76, 0.80)',  // gold
                    'borderColor'     => 'rgba(201, 168, 76, 1)',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 6,
                    'borderSkipped'   => false,
                ],
                [
                    'label'           => 'Snack Box',
                    'data'            => [100, 350, 500, 450, 700, 650, 1000],
                    'backgroundColor' => 'rgba(74, 138, 85, 0.80)',   // green
                    'borderColor'     => 'rgba(74, 138, 85, 1)',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 6,
                    'borderSkipped'   => false,
                ],
            ],
            'labels' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display'  => true,
                    'position' => 'bottom',
                    'labels'   => [
                        'padding'         => 20,
                        'usePointStyle'   => true,
                        'pointStyleWidth' => 10,
                        'font'            => ['size' => 12, 'family' => 'Lato'],
                    ],
                ],
                'tooltip' => [
                    'padding'      => 12,
                    'cornerRadius' => 8,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                    'ticks' => ['font' => ['size' => 11]],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(201, 168, 76, 0.08)',
                    ],
                    'ticks' => ['font' => ['size' => 11]],
                ],
            ],
            'animation'          => ['duration' => 800],
            'barPercentage'      => 0.65,
            'categoryPercentage' => 0.75,
        ];
    }
}