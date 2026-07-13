<?php

namespace App\Filament\Pages;

use App\Models\Order;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class WeeklyOrdersReport extends Page
{
    protected static ?string $navigationLabel = 'Weekly Orders Report';

    protected static ?int $navigationSort = 2;

    public string $selectedWeek;

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return Heroicon::OutlinedClipboardDocumentList;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'MARKET';
    }

    public function getView(): string
    {
        return 'filament.pages.weekly-orders-report';
    }

    public function mount(): void
    {
        $this->selectedWeek = now()
            ->startOfWeek(Carbon::MONDAY)
            ->toDateString();
    }

    public function getStartDateProperty(): Carbon
    {
        return Carbon::parse($this->selectedWeek)
            ->startOfWeek(Carbon::MONDAY);
    }

    public function getEndDateProperty(): Carbon
    {
        return Carbon::parse($this->selectedWeek)
            ->endOfWeek(Carbon::SUNDAY);
    }

    public function getWeekOptions(): array
    {
        $currentWeek = now()->startOfWeek(Carbon::MONDAY);

        $weeks = [];

        for ($i = -8; $i <= 4; $i++) {
            $start = $currentWeek->copy()->addWeeks($i)->startOfWeek(Carbon::MONDAY);
            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

            $weeks[$start->toDateString()] =
                'Week ' . $start->format('W') . ', ' . $start->format('Y') .
                ' (' . $start->translatedFormat('d M') . ' - ' . $end->translatedFormat('d M Y') . ')';
        }

        return $weeks;
    }

    public function getOrders(): Collection
    {
        return Order::with('items')
            ->whereDate('created_at', '>=', $this->startDate->toDateString())
            ->whereDate('created_at', '<=', $this->endDate->toDateString())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getTotalOrders(): int
    {
        return $this->getOrders()->count();
    }

    public function getTotalPorsi(): int
    {
        return $this->getOrders()
            ->flatMap(fn ($order) => $order->items)
            ->sum(fn ($item) => (int) ($item->jumlah_porsi ?? 0));
    }

    public function getProductSummary(): Collection
    {
        return $this->getOrders()
            ->flatMap(fn ($order) => $order->items)
            ->groupBy('menu')
            ->map(function ($items, $productName) {
                return [
                    'product' => $productName ?: '-',
                    'total_porsi' => $items->sum(fn ($item) => (int) ($item->jumlah_porsi ?? 0)),
                    'total_order' => $items->count(),
                ];
            })
            ->values();
    }

    public function getStatusLabel(?string $status): string
    {
        return match ($status) {
            'pending' => 'Pesanan Masuk',
            'on_going' => 'Pesanan Masuk',
            'in_progress' => 'Dalam Proses',
            'dalam_proses' => 'Dalam Proses',
            'done' => 'Selesai',
            'selesai' => 'Selesai',
            default => $status ? ucwords(str_replace('_', ' ', $status)) : '-',
        };
    }

    public function getStatusClass(?string $status): string
    {
        return match ($status) {
            'pending', 'on_going' => 'status-pending',
            'in_progress', 'dalam_proses' => 'status-progress',
            'done', 'selesai' => 'status-done',
            default => 'status-default',
        };
    }
}