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
    protected static ?int $navigationSort = 5;

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return Heroicon::OutlinedChartBar;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Produksi';
    }

    public function getView(): string
    {
        return 'filament.pages.production-report';
    }

    public string $filter = 'week';

    public function getProductions()
    {
        $query = Production::with('product');

        if ($this->filter === 'month') {
            $query->whereMonth('production_date', now()->month);
        } else {
            $query->whereBetween('production_date', [
                now()->startOfWeek(Carbon::MONDAY),
                now()->endOfWeek(Carbon::SUNDAY),
            ]);
        }

        return $query->orderBy('production_date', 'desc')->get();
    }

    public function getTotalWaste(): int
    {
        return $this->getProductions()
            ->filter(fn($p) => $p->status_waste === 'over')
            ->sum('selisih');
    }

    public function getTotalDeficit(): int
    {
        return $this->getProductions()
            ->filter(fn($p) => $p->status_waste === 'deficit')
            ->sum(fn($p) => abs($p->selisih));
    }
}