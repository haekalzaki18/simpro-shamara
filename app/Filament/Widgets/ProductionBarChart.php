<?php

namespace App\Filament\Widgets;

use App\Models\Production;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class ProductionBarChart extends ChartWidget
{
    protected ?string $heading = 'PRODUCTION REPORT';

    protected int|string|array $columnSpan = 1;

    public ?string $filter = 'week';

    public static function isDiscovered(): bool
    {
        return false;
    }

    protected function getFilters(): array
    {
        return [
            'week' => 'Minggu Ini',
            'month' => 'Bulan Ini',
        ];
    }

    protected function getData(): array
    {
        if ($this->filter === 'month') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();

            $days = collect();

            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $days->push($date->copy());
            }
        } else {
            $start = Carbon::now()->startOfWeek(Carbon::MONDAY);
            $end = Carbon::now()->endOfWeek(Carbon::SUNDAY);

            $days = collect([
                $start->copy(),
                $start->copy()->addDay(),
                $start->copy()->addDays(2),
                $start->copy()->addDays(3),
                $start->copy()->addDays(4),
                $start->copy()->addDays(5),
                $start->copy()->addDays(6),
            ]);
        }

        $productions = Production::query()
            ->where(function ($query) use ($start, $end) {
                $query
                    ->whereDate('production_date', '>=', $start->toDateString())
                    ->whereDate('production_date', '<=', $end->toDateString());
            })
            ->orWhere(function ($query) use ($start, $end) {
                $query
                    ->whereNull('production_date')
                    ->whereDate('created_at', '>=', $start->toDateString())
                    ->whereDate('created_at', '<=', $end->toDateString());
            })
            ->get();

        $labels = $days->map(fn ($day) => $day->translatedFormat('D, d M'));

        $targets = $days->map(function ($day) use ($productions) {
            return $productions
                ->filter(function ($production) use ($day) {
                    $date = $production->production_date
                        ? Carbon::parse($production->production_date)->toDateString()
                        : Carbon::parse($production->created_at)->toDateString();

                    return $date === $day->toDateString();
                })
                ->sum(function ($production) {
                    return (int) (
                        $production->target_dengan_toleransi
                        ?? $production->target_porsi
                        ?? $production->jumlah_produk_jadi
                        ?? 0
                    );
                });
        });

        $realisasi = $days->map(function ($day) use ($productions) {
            return $productions
                ->filter(function ($production) use ($day) {
                    $date = $production->production_date
                        ? Carbon::parse($production->production_date)->toDateString()
                        : Carbon::parse($production->created_at)->toDateString();

                    return $date === $day->toDateString();
                })
                ->sum(function ($production) {
                    return (int) (
                        $production->realisasi_porsi
                        ?? $production->jumlah_produk_jadi
                        ?? 0
                    );
                });
        });

        return [
            'datasets' => [
                [
                    'label' => 'Target',
                    'data' => $targets->values()->toArray(),
                    'backgroundColor' => 'rgba(201, 168, 76, 0.75)',
                    'borderColor' => 'rgba(201, 168, 76, 1)',
                    'borderWidth' => 1.5,
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                ],
                [
                    'label' => 'Realisasi',
                    'data' => $realisasi->values()->toArray(),
                    'backgroundColor' => 'rgba(74, 138, 85, 0.75)',
                    'borderColor' => 'rgba(74, 138, 85, 1)',
                    'borderWidth' => 1.5,
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                ],
            ],
            'labels' => $labels->values()->toArray(),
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
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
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