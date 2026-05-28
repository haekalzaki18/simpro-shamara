<?php
namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Production;
use Filament\Widgets\ChartWidget;

class MaterialPieChart extends ChartWidget
{
    protected ?string $heading = 'STATUS DISTRIBUSI';
    protected int | string | array $columnSpan = 1;

    public static function isDiscovered(): bool
    {
        return false;
    }

    protected function getData(): array
    {
        $onGoing    = Order::where('status', 'on_going')->count();
        $inProgress = Production::where('status', 'dalam_proses')->count();
        $done       = Order::where('status', 'done')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah',
                    'data' => [$onGoing, $inProgress, $done],
                    'backgroundColor' => [
                        'rgba(201, 168, 76, 0.85)',
                        'rgba(74, 138, 85, 0.85)',
                        'rgba(45, 90, 53, 0.85)',
                    ],
                    'borderColor' => [
                        'rgba(201, 168, 76, 1)',
                        'rgba(74, 138, 85, 1)',
                        'rgba(45, 90, 53, 1)',
                    ],
                    'borderWidth' => 2,
                    'hoverOffset' => 12,
                    'hoverBorderWidth' => 3,
                ],
            ],
            'labels' => ['On Going', 'In Progress', 'Done'],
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
                        'font' => ['size' => 12, 'family' => 'Lato'],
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
