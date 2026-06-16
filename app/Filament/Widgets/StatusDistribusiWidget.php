<?php
namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Production;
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
    protected int|string|array $columnSpan = 1;
    protected ?string $pollingInterval = '5s';

    public function lihatDetailAction(): Action
    {
        return Action::make('lihatDetail')
            ->label('Lihat Detail')
            ->icon('heroicon-o-eye')
            ->color('warning')
            ->modalHeading('Detail Pesanan Per Status')
            ->modalWidth('5xl')
            ->modalContent(function () {
                $orders = Order::select('nomor_pesanan', 'nama_pemesan', 'tanggal_acara', 'tempat_acara', 'status')
                    ->latest()
                    ->get()
                    ->groupBy('status');

                // Ambil produksi yang dalam_proses untuk ditampilkan di In Progress
                $produksiDalamProses = Production::with('product')
                    ->where('status', 'dalam_proses')
                    ->latest()
                    ->get();

                $statusMap = [
                    'on_going'    => ['label' => 'On Going',    'color' => '#c9a84c'],
                    'in_progress' => ['label' => 'In Progress', 'color' => '#4a8a55'],
                    'done'        => ['label' => 'Done',        'color' => '#2d5a35'],
                ];

                $html = '';

                // On Going & Done dari Orders
                foreach (['on_going', 'done'] as $key) {
                    $info  = $statusMap[$key];
                    $items = $orders->get($key, collect());
                    $html .= '<div style="margin-bottom:1.5rem;">';
                    $html .= '<h3 style="color:'.$info['color'].';font-size:0.85rem;font-weight:700;margin-bottom:0.5rem;">'
                        .$info['label']
                        .' <span style="font-weight:400;">('.$items->count().' pesanan)</span></h3>';

                    if ($items->count() > 0) {
                        $html .= '<table style="width:100%;font-size:0.82rem;border-collapse:collapse;">';
                        $html .= '<thead><tr style="background:#f9f3e8;">';
                        $html .= '<th style="text-align:left;padding:8px 10px;">No. Pesanan</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;">Nama Pemesan</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;">Tanggal Acara</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;">Tempat</th>';
                        $html .= '</tr></thead><tbody>';
                        foreach ($items as $i => $order) {
                            $bg = $i % 2 === 0 ? '#fff' : '#fafafa';
                            $html .= '<tr style="background:'.$bg.';">';
                            $html .= '<td style="padding:8px 10px;">'.e($order->nomor_pesanan).'</td>';
                            $html .= '<td style="padding:8px 10px;">'.e($order->nama_pemesan).'</td>';
                            $html .= '<td style="padding:8px 10px;">'.e($order->tanggal_acara).'</td>';
                            $html .= '<td style="padding:8px 10px;">'.e($order->tempat_acara).'</td>';
                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table>';
                    } else {
                        $html .= '<p style="font-style:italic;font-size:0.8rem;color:#999;">Tidak ada pesanan.</p>';
                    }
                    $html .= '</div>';
                }

                // In Progress dari Productions (status = dalam_proses)
                $info = $statusMap['in_progress'];
                $html .= '<div style="margin-bottom:1.5rem;">';
                $html .= '<h3 style="color:'.$info['color'].';font-size:0.85rem;font-weight:700;margin-bottom:0.5rem;">'
                    .'In Progress'
                    .' <span style="font-weight:400;">('.$produksiDalamProses->count().' produksi)</span></h3>';

                if ($produksiDalamProses->count() > 0) {
                    $html .= '<table style="width:100%;font-size:0.82rem;border-collapse:collapse;">';
                    $html .= '<thead><tr style="background:#f9f3e8;">';
                    $html .= '<th style="text-align:left;padding:8px 10px;">Tanggal Produksi</th>';
                    $html .= '<th style="text-align:left;padding:8px 10px;">Nama Produk</th>';
                    $html .= '<th style="text-align:left;padding:8px 10px;">Status</th>';
                    $html .= '</tr></thead><tbody>';
                    foreach ($produksiDalamProses as $i => $prod) {
                        $bg = $i % 2 === 0 ? '#fff' : '#fafafa';
                        $html .= '<tr style="background:'.$bg.';">';
                        $html .= '<td style="padding:8px 10px;">'.e($prod->created_at->format('d M Y - H:i')).'</td>';
                        $html .= '<td style="padding:8px 10px;">'.e($prod->product->name ?? '-').'</td>';
                        $html .= '<td style="padding:8px 10px;"><span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:999px;font-size:0.75rem;font-weight:600;">Dalam Proses</span></td>';
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table>';
                } else {
                    $html .= '<p style="font-style:italic;font-size:0.8rem;color:#999;">Tidak ada produksi dalam proses.</p>';
                }
                $html .= '</div>';

                return new \Illuminate\Support\HtmlString($html);
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }
}
