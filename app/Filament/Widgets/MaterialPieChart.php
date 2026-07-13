<?php

namespace App\Filament\Widgets;

use App\Models\Production;
use Filament\Widgets\ChartWidget;

class MaterialPieChart extends ChartWidget
{
    protected ?string $heading = 'STATUS DISTRIBUSI';

    protected int|string|array $columnSpan = 1;

    public static function isDiscovered(): bool
    {
        return false;
    }

    protected function getData(): array
    {
        /*
         * Dalam Proses:
         * Data produksi yang sudah dikirim ke dapur dan sedang dikerjakan.
         */
        $dalamProses = Production::whereIn('status', ['dalam_proses', 'in_progress'])
            ->count();

        /*
         * Selesai:
         * Data produksi yang sudah selesai.
         */
        $selesai = Production::whereIn('status', ['selesai', 'done'])
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah',
                    'data' => [
                        $dalamProses,
                        $selesai,
                    ],
                    'backgroundColor' => [
                    'rgba(201, 168, 76, 0.85)', // Dalam Proses = kuning
                    'rgba(45, 90, 53, 0.85)',   // Selesai = hijau
                    ],
                    'borderColor' => [
                    'rgba(201, 168, 76, 1)', // Dalam Proses = kuning
                    'rgba(45, 90, 53, 1)',   // Selesai = hijau
                    ],
                    'borderWidth' => 2,
                    'hoverOffset' => 12,
                    'hoverBorderWidth' => 3,
                ],
            ],
            'labels' => [
                'Dalam Proses',
                'Selesai',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'right',
                    'labels' => [
                        'color' => '#c9a84c',
                        'padding' => 20,
                        'usePointStyle' => true,
                        'pointStyleWidth' => 10,
                        'font' => [
                            'size' => 12,
                            'family' => 'Lato',
                        ],
                    ],
                ],
                'tooltip' => [
                    'padding' => 12,
                    'cornerRadius' => 8,
                    'displayColors' => true,
                ],
            ],
            'cutout' => '65%',
            'animation' => [
                'animateRotate' => true,
                'duration' => 800,
            ],
        ];
    }
}