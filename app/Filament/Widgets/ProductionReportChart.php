<?php

namespace App\Filament\Widgets;

use App\Models\Production;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Widgets\Widget;

class ProductionReportChart extends Widget implements HasForms, HasActions
{
    use InteractsWithActions;
    use InteractsWithForms;

    protected string $view = 'filament.widgets.production-report-chart';
    protected int|string|array $columnSpan = 1;
    protected static ?int $sort = 1;

    public function lihatDetailAction(): Action
    {
        return Action::make('lihatDetail')
            ->label('Lihat Detail')
            ->icon('heroicon-o-eye')
            ->color('success')
            ->modalHeading('Detail Produksi Per Status')
            ->modalContent(function () {
                $productions = Production::with('product')
                    ->orderBy('production_date', 'desc')
                    ->get()
                    ->groupBy(fn($p) => $p->status_waste);

                $statusMap = [
                    'over'    => ['label' => 'Over Production', 'color' => '#c9a84c'],
                    'deficit' => ['label' => 'Deficit',         'color' => '#e05252'],
                    'normal'  => ['label' => 'Normal',          'color' => '#4a8a55'],
                    'pending' => ['label' => 'Pending',         'color' => '#6b7280'],
                ];

                $html = '';
                foreach ($statusMap as $key => $info) {
                    $items = $productions->get($key, collect());
                    $html .= '<div style="margin-bottom:1.5rem;">';
                    $html .= '<h3 style="color:'.$info['color'].';font-size:0.85rem;font-weight:700;margin-bottom:0.5rem;">'
                        .$info['label']
                        .' <span style="color:#c8b89a;font-weight:400;">('.$items->count().' produksi)</span></h3>';

                    if ($items->count() > 0) {
                        $html .= '<table style="width:100%;font-size:0.82rem;border-collapse:collapse;">';
                        $html .= '<thead>';
                        $html .= '<tr style="background-color:rgba(45,90,53,0.5);border-bottom:2px solid rgba(201,168,76,0.4);">';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;font-weight:700;">Tanggal</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;font-weight:700;">Produk</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;font-weight:700;">Target</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;font-weight:700;">Realisasi</th>';
                        $html .= '<th style="text-align:left;padding:8px 10px;color:#e8c97a;font-weight:700;">Selisih</th>';
                        $html .= '</tr>';
                        $html .= '</thead><tbody>';
                        foreach ($items as $i => $prod) {
                            $bg = $i % 2 === 0 ? 'rgba(13,25,15,0.85)' : 'rgba(74,138,85,0.07)';
                            $selisih = $prod->selisih;
                            $selisihColor = $selisih > 0 ? '#c9a84c' : ($selisih < 0 ? '#e05252' : '#4a8a55');
                            $selisihText = $selisih > 0 ? '+'.$selisih : $selisih;
                            $html .= '<tr style="background-color:'.$bg.';border-bottom:1px solid rgba(201,168,76,0.1);">';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;font-size:0.82rem;">'.$prod->production_date->format('d M Y').'</td>';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;font-size:0.82rem;">'.($prod->product->name ?? '-').'</td>';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;font-size:0.82rem;">'.$prod->target_dengan_toleransi.' porsi</td>';
                            $html .= '<td style="padding:8px 10px;color:#f0e6d0;font-size:0.82rem;">'.($prod->realisasi_porsi ?? '-').' porsi</td>';
                            $html .= '<td style="padding:8px 10px;color:'.$selisihColor.';font-size:0.82rem;font-weight:600;">'.$selisihText.'</td>';
                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table>';
                    } else {
                        $html .= '<p style="color:#c8b89a;font-style:italic;font-size:0.8rem;padding:8px 0;">Tidak ada data produksi.</p>';
                    }
                    $html .= '</div>';
                }

                return new \Illuminate\Support\HtmlString($html);
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }
}