<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Material;

class ProductStockChart extends ChartWidget
{
    protected ?string $heading = 'Ketersediaan Stok Bahan Baku';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $materials = Material::all();

        // Palet gold-to-green gradient manual per bar
        $colors = [
            'rgba(201, 168, 76,  0.80)',
            'rgba(163, 140, 60,  0.80)',
            'rgba(74,  138, 85,  0.80)',
            'rgba(45,  90,  53,  0.80)',
            'rgba(30,  58,  36,  0.80)',
        ];

        $borderColors = [
            'rgba(201, 168, 76,  1)',
            'rgba(163, 140, 60,  1)',
            'rgba(74,  138, 85,  1)',
            'rgba(45,  90,  53,  1)',
            'rgba(30,  58,  36,  1)',
        ];

        $count = $materials->count();
        $bgColors     = array_slice(array_merge(...array_fill(0, (int)ceil($count / 5) + 1, $colors)), 0, $count);
        $brColors     = array_slice(array_merge(...array_fill(0, (int)ceil($count / 5) + 1, $borderColors)), 0, $count);

        return [
            'datasets' => [
                [
                    'label'           => 'Stok Tersedia',
                    'data'            => $materials->pluck('stock')->toArray(),
                    'backgroundColor' => $bgColors,
                    'borderColor'     => $brColors,
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 6,
                    'borderSkipped'   => false,
                ],
            ],
            'labels' => $materials->map(fn($m) => "{$m->name} ({$m->unit})")->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false, // tidak perlu, sudah jelas dari label axis
                ],
                'tooltip' => [
                    'padding'      => 12,
                    'cornerRadius' => 8,
                ],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(201, 168, 76, 0.08)',
                    ],
                    'ticks' => ['font' => ['size' => 11]],
                ],
                'y' => [
                    'grid' => ['display' => false],
                    'ticks' => ['font' => ['size' => 11]],
                ],
            ],
            'animation' => ['duration' => 800],
            'barPercentage' => 0.6,
        ];
    }
}