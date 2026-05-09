<?php

namespace App\Filament\Widgets;

use App\Models\Production;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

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
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
            $days = collect();
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                $days->push($d->copy());
            }
        } else {
            $start = now()->startOfWeek(Carbon::MONDAY);
            $end = now()->endOfWeek(Carbon::SUNDAY);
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

        $productions = Production::whereBetween('production_date', [$start, $end])->get();

        $labels = $days->map(fn($d) => $d->translatedFormat('D, d M'));
        $targets = $days->map(fn($d) =>
            $productions->where('production_date', $d->toDateString())
                ->sum('target_dengan_toleransi')
        );
        $realisasi = $days->map(fn($d) =>
            $productions->where('production_date', $d->toDateString())
                ->sum('realisasi_porsi')
        );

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
            'onClick' => null,
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'color' => '#c9a84c',
                        'padding' => 20,
                        'usePointStyle' => true,
                        'pointStyleWidth' => 10,
                        'font' => ['size' => 12, 'family' => 'Lato'],
                    ],
                ],
            ],
            'scales' => [
                'x' => ['grid' => ['display' => false]],
                'y' => ['beginAtZero' => true],
            ],
            'animation' => ['duration' => 800],
            'barPercentage' => 0.65,
            'categoryPercentage' => 0.75,
        ];
    }
}