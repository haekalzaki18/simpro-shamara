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

    protected string $view = 'filament.widgets.status-distribusi-widget';
    protected int | string | array $columnSpan = 1;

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
                    $html .= '<h3 style="color:'.$info['color'].';font-size:0.85rem;font-weight:700;margin-bottom:0.5rem;">'
                        .$info['label']
                        .' <span style="color:#c8b89a;font-weight:400;">('.$items->count().' pesanan)</span></h3>';

                    if ($items->count() > 0) {
                        $html .= '<table style="width:100%;font-size:0.82rem;border-collapse:collapse;">';
                        $html .= '<thead>';
                        $html .= '<tr style="background-color:rgba(45,90,53,0.5);border-bottom:2px solid rgba(201,168,76,0.4);">';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;-webkit-text-fill-color:#e8c97a;font-weight:700;">No. Pesanan</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;-webkit-text-fill-color:#e8c97a;font-weight:700;">Nama Pemesan</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;-webkit-text-fill-color:#e8c97a;font-weight:700;">Tanggal Acara</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;-webkit-text-fill-color:#e8c97a;font-weight:700;">Tempat</th>';
                        $html .= '</tr>';
                        $html .= '</thead><tbody>';
                        foreach ($items as $i => $order) {
                            $bg = $i % 2 === 0 ? 'rgba(13,25,15,0.85)' : 'rgba(74,138,85,0.07)';
                            $html .= '<tr style="background-color:'.$bg.';border-bottom:1px solid rgba(201,168,76,0.1);">';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;-webkit-text-fill-color:#f0e6d0;font-size:0.82rem;">'.$order->nomor_pesanan.'</td>';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;-webkit-text-fill-color:#f0e6d0;font-size:0.82rem;">'.$order->nama_pemesan.'</td>';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;-webkit-text-fill-color:#f0e6d0;font-size:0.82rem;">'.$order->tanggal_acara.'</td>';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;-webkit-text-fill-color:#f0e6d0;font-size:0.82rem;">'.$order->tempat_acara.'</td>';
                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table>';
                    } else {
                        $html .= '<p style="color:#c8b89a;font-style:italic;font-size:0.8rem;padding:8px 0;">Tidak ada pesanan.</p>';
                    }
                    $html .= '</div>';
                }

                return new \Illuminate\Support\HtmlString($html);
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }
}