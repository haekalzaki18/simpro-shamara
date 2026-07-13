<?php

namespace App\Filament\Pages;

use App\Models\Production;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;

class ProductionReport extends Page
{
    protected static ?string $navigationLabel = 'Production Report';

    protected static ?int $navigationSort = 4;

    public string $filter = 'week';

    public static function getNavigationIcon(): string | BackedEnum | null
    {
        return Heroicon::OutlinedChartBar;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'PRODUKSI';
    }

    public function getView(): string
    {
        return 'filament.pages.production-report';
    }

    public function getProductions()
    {
        $query = Production::with('product');

        if ($this->filter === 'month') {
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
        } else {
            $start = now()->startOfWeek(Carbon::MONDAY);
            $end = now()->endOfWeek(Carbon::SUNDAY);
        }

        $query->where(function ($query) use ($start, $end) {
            $query
                ->whereBetween('production_date', [$start, $end])
                ->orWhere(function ($query) use ($start, $end) {
                    $query
                        ->whereNull('production_date')
                        ->whereBetween('created_at', [$start, $end]);
                });
        });

        return $query
            ->orderByRaw('COALESCE(production_date, created_at) DESC')
            ->get();
    }

    public function getTotalWaste(): int
    {
        return $this->getProductions()
            ->filter(fn ($production) => $production->status_waste === 'over')
            ->sum('selisih');
    }

    public function getTotalDeficit(): int
    {
        return $this->getProductions()
            ->filter(fn ($production) => $production->status_waste === 'deficit')
            ->sum(fn ($production) => abs($production->selisih));
    }
}