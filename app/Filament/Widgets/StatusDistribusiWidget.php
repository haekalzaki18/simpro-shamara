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
                    $html .= '<h3 class="modal-status-title" style="color:'.$info['color'].';font-size:0.85rem;font-weight:700;margin-bottom:0.5rem;">'
                        .$info['label']
                        .' <span class="modal-status-count" style="font-weight:400;">('.$items->count().' pesanan)</span></h3>';

                    if ($items->count() > 0) {
                        $html .= '<table class="modal-distribusi-table" style="width:100%;font-size:0.82rem;border-collapse:collapse;">';
                        $html .= '<thead>';
                        $html .= '<tr class="modal-distribusi-thead-row">';
                        $html .= '<th class="modal-distribusi-th" style="text-align:left;padding:8px 10px;font-weight:700;">No. Pesanan</th>';
                        $html .= '<th class="modal-distribusi-th" style="text-align:left;padding:8px 10px;font-weight:700;">Nama Pemesan</th>';
                        $html .= '<th class="modal-distribusi-th" style="text-align:left;padding:8px 10px;font-weight:700;">Tanggal Acara</th>';
                        $html .= '<th class="modal-distribusi-th" style="text-align:left;padding:8px 10px;font-weight:700;">Tempat</th>';
                        $html .= '</tr>';
                        $html .= '</thead><tbody>';
                        foreach ($items as $i => $order) {
                            $html .= '<tr class="modal-distribusi-row '.($i % 2 === 0 ? 'modal-distribusi-row-even' : 'modal-distribusi-row-odd').'">';
                            $html .= '<td class="modal-distribusi-td" style="padding:8px 10px;font-size:0.82rem;">'.e($order->nomor_pesanan).'</td>';
                            $html .= '<td class="modal-distribusi-td" style="padding:8px 10px;font-size:0.82rem;">'.e($order->nama_pemesan).'</td>';
                            $html .= '<td class="modal-distribusi-td" style="padding:8px 10px;font-size:0.82rem;">'.e($order->tanggal_acara).'</td>';
                            $html .= '<td class="modal-distribusi-td" style="padding:8px 10px;font-size:0.82rem;">'.e($order->tempat_acara).'</td>';
                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table>';
                    } else {
                        $html .= '<p class="modal-distribusi-empty" style="font-style:italic;font-size:0.8rem;padding:8px 0;">Tidak ada pesanan.</p>';
                    }
                    $html .= '</div>';
                }

                return new \Illuminate\Support\HtmlString($html);
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }
}