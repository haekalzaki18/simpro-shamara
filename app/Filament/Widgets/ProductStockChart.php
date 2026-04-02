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

        return [
            'datasets' => [
                [
                    'label' => 'Stok Tersedia',
                    'data' => $materials->pluck('stock')->toArray(),
                    'backgroundColor' => ['#a7f3d0', '#2dd4bf', '#38bdf8', '#3b82f6', '#1e3a8a'], 
                ],
            ],
            'labels' => $materials->map(fn ($m) => "{$m->name} ({$m->unit})")->toArray(),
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
                    'display' => true,
                ],
            ],
        ];
    }
}