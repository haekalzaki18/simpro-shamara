<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Widgets\Widget;

class StatusDistribusiWidget extends Widget implements HasForms, HasActions
{
    use InteractsWithActions;
    use InteractsWithForms;

    protected int | string | array $columnSpan = 1;

    public function getView(): string
    {
        return 'filament.widgets.status-distribusi-widget';
    }

    public function lihatDetailAction(): Action
    {
        return Action::make('lihatDetail')
            ->label('Lihat Detail')
            ->icon('heroicon-o-eye')
            ->color('warning')
            ->modalHeading('Detail Pesanan Per Status')
            ->modalContent(function () {
                $orders = Order::select('nomor_pesanan', 'nama_pemesan', 'tanggal_acara', 'tempat_acara', 'status')
                    ->latest()
                    ->get()
                    ->groupBy('status');

                $statusMap = [
                    'on_going'    => ['label' => 'On Going',    'color' => '#c9a84c'],
                    'in_progress' => ['label' => 'In Progress', 'color' => '#4a8a55'],
                    'done'        => ['label' => 'Done',        'color' => '#2d5a35'],
                ];

                $html = '';
                foreach ($statusMap as $key => $info) {
                    $items = $orders->get($key, collect());
                    $html .= '<div style="margin-bottom:1.5rem;">';
                    $html .= '<h3 style="color:'.$info['color'].';font-size:0.85rem;font-weight:600;margin-bottom:0.5rem;">'.$info['label'].' ('.$items->count().' pesanan)</h3>';

                    if ($items->count() > 0) {
                        $html .= '<table style="width:100%;font-size:0.8rem;border-collapse:collapse;">';
                        $html .= '<thead><tr style="border-bottom:1px solid rgba(201,168,76,0.3);">';
                        $html .= '<th style="text-align:left;padding:6px 8px;color:#c9a84c;">No. Pesanan</th>';
                        $html .= '<th style="text-align:left;padding:6px 8px;color:#c9a84c;">Nama Pemesan</th>';
                        $html .= '<th style="text-align:left;padding:6px 8px;color:#c9a84c;">Tanggal Acara</th>';
                        $html .= '<th style="text-align:left;padding:6px 8px;color:#c9a84c;">Tempat</th>';
                        $html .= '</tr></thead><tbody>';
                        foreach ($items as $order) {
                            $html .= '<tr style="border-bottom:1px solid rgba(201,168,76,0.08);">';
                            $html .= '<td style="padding:6px 8px;color:#c8b89a;">'.$order->nomor_pesanan.'</td>';
                            $html .= '<td style="padding:6px 8px;color:#c8b89a;">'.$order->nama_pemesan.'</td>';
                            $html .= '<td style="padding:6px 8px;color:#c8b89a;">'.$order->tanggal_acara.'</td>';
                            $html .= '<td style="padding:6px 8px;color:#c8b89a;">'.$order->tempat_acara.'</td>';
                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table>';
                    } else {
                        $html .= '<p style="color:#6a5a3a;font-style:italic;font-size:0.8rem;">Tidak ada pesanan.</p>';
                    }
                    $html .= '</div>';
                }

                return new \Illuminate\Support\HtmlString($html);
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }
}