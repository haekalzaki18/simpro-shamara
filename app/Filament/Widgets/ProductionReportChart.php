<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ProductionReportChart extends ChartWidget
{
    // Judul Grafik
    protected ?string $heading = 'PRODUCTION REPORT';
    
    protected static ?int $sort = 1;

    // Ukuran 1 agar memakan setengah layar (bisa berdampingan)
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Target',
                    // Data angka sesuai gambar referensi Anda
                    'data' => [1000, 800, 500, 200, 350, 650, 750],
                    // Warna Biru Muda (#7dd3fc)
                    'backgroundColor' => '#7dd3fc',
                    'borderColor' => '#7dd3fc',
                ],
                [
                    'label' => 'Realisasi',
                    // Data angka realisasi (sedikit variasi dari target)
                    'data' => [950, 800, 510, 200, 350, 660, 760],
                    // Warna Biru Tua (#0c4a6e)
                    'backgroundColor' => '#0c4a6e',
                    'borderColor' => '#0c4a6e',
                ],
            ],
            // Label Hari dalam seminggu
            'labels' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        ];
    }

    protected function getType(): string
    {
        // Jenis grafik batang (bar)
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom', // Keterangan Target/Realisasi di bawah
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}