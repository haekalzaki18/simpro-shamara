<?php
namespace App\Filament\Pages;

use App\Models\Order;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class WeeklyOrdersReport extends Page
{
    protected static ?string $navigationLabel = 'Weekly Orders Report';
    protected static ?int $navigationSort = 6;

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return Heroicon::OutlinedClipboardDocumentList;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Market';
    }

    public function getView(): string
    {
        return 'filament.pages.weekly-orders-report';
    }

    public string $selectedWeek = '';

    public function mount(): void
    {
        $this->selectedWeek = Carbon::now()->startOfWeek()->format('Y-m-d');
    }

    public function getOrders()
    {
        $start = Carbon::parse($this->selectedWeek)->startOfWeek();
        $end   = Carbon::parse($this->selectedWeek)->endOfWeek();

        return Order::with('items')
            ->whereBetween('tanggal_acara', [$start, $end])
            ->orderBy('tanggal_acara')
            ->get();
    }

    public function getTotalPorsi()
    {
        return $this->getOrders()->sum(fn($o) => $o->items->sum('jumlah_porsi'));
    }
}
