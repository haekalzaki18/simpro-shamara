<x-filament-panels::page>
    {{-- Filter --}}
    <div style="display:flex; gap:12px; margin-bottom:24px;">
        <button wire:click="$set('filter', 'week')"
            style="padding:8px 16px; border-radius:8px; font-size:14px; font-weight:500; cursor:pointer; transition:all 0.2s; border:1px solid rgba(255,255,255,0.15);
                {{ $filter === 'week' ? 'background:#d4a843; color:#1a1a1a;' : 'background:var(--fi-color-gray-800,#fff); color:var(--fi-color-gray-100,#374151);' }}">
            Minggu Ini
        </button>
        <button wire:click="$set('filter', 'month')"
            style="padding:8px 16px; border-radius:8px; font-size:14px; font-weight:500; cursor:pointer; transition:all 0.2s; border:1px solid rgba(255,255,255,0.15);
                {{ $filter === 'month' ? 'background:#d4a843; color:#1a1a1a;' : 'background:var(--fi-color-gray-800,#fff); color:var(--fi-color-gray-100,#374151);' }}">
            Bulan Ini
        </button>
    </div>

    {{-- Summary Cards --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px;">
        <div style="background:var(--fi-color-gray-800,#fff); border-radius:12px; padding:20px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2);">
            <p style="font-size:11px; color:var(--fi-color-gray-400,#9ca3af); text-transform:uppercase; letter-spacing:0.05em; margin:0;">Total Produksi</p>
            <p style="font-size:26px; font-weight:700; color:var(--fi-color-gray-100,#1f2937); margin:6px 0 0;">{{ $this->getProductions()->count() }} sesi</p>
        </div>
        <div style="background:rgba(212,168,67,0.12); border-radius:12px; padding:20px; border:1px solid rgba(212,168,67,0.25); box-shadow:0 1px 4px rgba(0,0,0,0.2);">
            <p style="font-size:11px; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em; margin:0;">Total Over-production</p>
            <p style="font-size:26px; font-weight:700; color:#d4a843; margin:6px 0 0;">{{ $this->getTotalWaste() }} porsi</p>
            <p style="font-size:11px; color:#d4a843; opacity:0.7; margin:4px 0 0;">food waste terdeteksi</p>
        </div>
        <div style="background:rgba(239,68,68,0.1); border-radius:12px; padding:20px; border:1px solid rgba(239,68,68,0.2); box-shadow:0 1px 4px rgba(0,0,0,0.2);">
            <p style="font-size:11px; color:#ef4444; text-transform:uppercase; letter-spacing:0.05em; margin:0;">Total Deficit</p>
            <p style="font-size:26px; font-weight:700; color:#ef4444; margin:6px 0 0;">{{ $this->getTotalDeficit() }} porsi</p>
            <p style="font-size:11px; color:#ef4444; opacity:0.7; margin:4px 0 0;">pesanan berisiko tidak terpenuhi</p>
        </div>
    </div>

    {{-- Tabel Detail --}}
    <div style="background:var(--fi-color-gray-800,#fff); border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2); overflow:hidden;">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <thead>
                    <tr style="background:rgba(180,140,60,0.15); border-bottom:1px solid rgba(255,255,255,0.1);">
                        <th style="padding:12px 16px; text-align:left; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">Tanggal</th>
                        <th style="padding:12px 16px; text-align:left; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">Produk</th>
                        <th style="padding:12px 16px; text-align:right; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">Target</th>
                        <th style="padding:12px 16px; text-align:right; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">+Toleransi</th>
                        <th style="padding:12px 16px; text-align:right; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">Realisasi</th>
                        <th style="padding:12px 16px; text-align:right; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">Selisih</th>
                        <th style="padding:12px 16px; text-align:center; font-size:11px; font-weight:600; color:#d4a843; text-transform:uppercase; letter-spacing:0.05em;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->getProductions() as $i => $production)
                    @php $rowBg = $i % 2 === 0 ? 'transparent' : 'rgba(255,255,255,0.03)'; @endphp
                    <tr style="background:{{ $rowBg }}; border-top:1px solid rgba(255,255,255,0.07);">
                        <td style="padding:12px 16px; color:var(--fi-color-gray-400,#6b7280);">
                            {{ $production->production_date->format('d M Y') }}
                        </td>
                        <td style="padding:12px 16px; font-weight:500; color:var(--fi-color-gray-100,#1f2937);">
                            {{ $production->product->name ?? '-' }}
                        </td>
                        <td style="padding:12px 16px; text-align:right; color:var(--fi-color-gray-400,#6b7280);">
                            {{ number_format($production->target_porsi) }}
                        </td>
                        <td style="padding:12px 16px; text-align:right; color:#d4a843; font-weight:500;">
                            {{ number_format($production->target_dengan_toleransi) }}
                        </td>
                        <td style="padding:12px 16px; text-align:right; color:var(--fi-color-gray-100,#1f2937); font-weight:500;">
                            {{ $production->realisasi_porsi ? number_format($production->realisasi_porsi) : '-' }}
                        </td>
                        <td style="padding:12px 16px; text-align:right; font-weight:600;
                            color:{{ $production->selisih > 0 ? '#d4a843' : ($production->selisih < 0 ? '#ef4444' : '#22c55e') }};">
                            {{ $production->realisasi_porsi ? ($production->selisih > 0 ? '+' : '') . number_format($production->selisih) : '-' }}
                        </td>
                        <td style="padding:12px 16px; text-align:center;">
                            @if($production->status_waste === 'over')
                                <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:500; background:rgba(212,168,67,0.15); color:#d4a843;">⚠ Over</span>
                            @elseif($production->status_waste === 'deficit')
                                <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:500; background:rgba(239,68,68,0.15); color:#ef4444;">🔴 Deficit</span>
                            @elseif($production->status_waste === 'normal')
                                <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:500; background:rgba(34,197,94,0.15); color:#22c55e;">✅ Normal</span>
                            @else
                                <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:500; background:rgba(255,255,255,0.08); color:var(--fi-color-gray-400,#9ca3af);">— Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding:32px 16px; text-align:center; color:var(--fi-color-gray-400,#9ca3af);">
                            Belum ada data produksi untuk periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
