<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class MaterialPieChart extends ChartWidget
{
    protected ?string $heading = 'STATUS DISTRIBUSI';
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Box',
                    // Angka sementara sesuai desain Anda
                    'data' => [350, 600, 450], 
                    // Warna hijau senada
                    'backgroundColor' => ['#84cc16', '#10b981', '#059669'], 
                ],
            ],
            'labels' => ['On Going', 'In Progress', 'Done'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
    
    // Memindahkan teks keterangan ke sebelah kanan pie chart
    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'right',
                ],
            ],
        ];
    }
}