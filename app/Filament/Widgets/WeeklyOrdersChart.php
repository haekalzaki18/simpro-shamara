<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class WeeklyOrdersChart extends ChartWidget
{
    protected ?string $heading = 'TOTAL PESANAN MINGGUAN';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        $days = collect([
            $startOfWeek->copy(),
            $startOfWeek->copy()->addDay(),
            $startOfWeek->copy()->addDays(2),
            $startOfWeek->copy()->addDays(3),
            $startOfWeek->copy()->addDays(4),
            $startOfWeek->copy()->addDays(5),
            $startOfWeek->copy()->addDays(6),
        ]);

        $orders = Order::with('items')
            ->whereDate('created_at', '>=', $startOfWeek->toDateString())
            ->whereDate('created_at', '<=', $endOfWeek->toDateString())
            ->get();

        $productNames = $orders
            ->flatMap(fn ($order) => $order->items->pluck('menu'))
            ->filter()
            ->unique()
            ->values();

        if ($productNames->isEmpty()) {
            $productNames = collect(['Belum Ada Pesanan']);
        }

        $colors = [
            [
                'background' => 'rgba(201, 168, 76, 0.80)',
                'border' => 'rgba(201, 168, 76, 1)',
            ],
            [
                'background' => 'rgba(74, 138, 85, 0.80)',
                'border' => 'rgba(74, 138, 85, 1)',
            ],
            [
                'background' => 'rgba(80, 120, 160, 0.80)',
                'border' => 'rgba(80, 120, 160, 1)',
            ],
            [
                'background' => 'rgba(160, 100, 80, 0.80)',
                'border' => 'rgba(160, 100, 80, 1)',
            ],
        ];

        $datasets = $productNames->map(function ($productName, $index) use ($days, $orders, $colors) {
            $color = $colors[$index % count($colors)];

            $data = $days->map(function ($day) use ($orders, $productName) {
                return $orders
                    ->filter(fn ($order) => Carbon::parse($order->created_at)->toDateString() === $day->toDateString())
                    ->flatMap(fn ($order) => $order->items)
                    ->filter(fn ($item) => $item->menu === $productName)
                    ->sum(fn ($item) => (int) ($item->jumlah_porsi ?? 0));
            });

            return [
                'label' => $productName,
                'data' => $data->values()->toArray(),
                'backgroundColor' => $color['background'],
                'borderColor' => $color['border'],
                'borderWidth' => 1.5,
                'borderRadius' => 6,
                'borderSkipped' => false,
            ];
        })->values()->toArray();

        return [
            'datasets' => $datasets,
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
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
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
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'font' => [
                            'size' => 11,
                        ],
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(201, 168, 76, 0.08)',
                    ],
                    'ticks' => [
                        'font' => [
                            'size' => 11,
                        ],
                    ],
                ],
            ],
            'animation' => [
                'duration' => 800,
            ],
            'barPercentage' => 0.65,
            'categoryPercentage' => 0.75,
        ];
    }
}