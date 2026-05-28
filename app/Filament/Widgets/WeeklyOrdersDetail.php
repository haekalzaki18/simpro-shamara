<?php
namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Widgets\Widget;
use Carbon\Carbon;

class WeeklyOrdersDetail extends Widget implements HasForms, HasActions
{
    use InteractsWithActions;
    use InteractsWithForms;

    protected string $view = 'filament.widgets.weekly-orders-detail';
    protected int|string|array $columnSpan = 1;
    protected static ?int $sort = 2;

    public function lihatDetailAction(): Action
    {
        return Action::make('lihatDetail')
            ->label('Lihat Detail')
            ->icon('heroicon-o-eye')
            ->color('success')
            ->modalHeading('Detail Pesanan Minggu Ini')
            ->modalWidth('7xl')
            ->modalContent(function () {
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek   = Carbon::now()->endOfWeek();

                $orders = Order::with('orderItems')
                    ->whereBetween('tanggal_acara', [$startOfWeek, $endOfWeek])
                    ->orderBy('tanggal_acara')
                    ->get();

                return view('filament.modals.weekly-orders-detail', compact('orders'));
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }
}
