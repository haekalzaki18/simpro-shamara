<x-filament-panels::page>
    <div style="display:flex; flex-direction:column; gap:16px;">

        {{-- Stats Overview --}}
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px;">
            <div style="background:var(--fi-color-gray-800, #fff); border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2); padding:20px; text-align:center;">
                <p style="font-size:28px; font-weight:700; color:var(--fi-color-gray-100, #1f2937); margin:0;">{{ $this->getTotalMaterials() }}</p>
                <p style="font-size:12px; color:var(--fi-color-gray-400, #9ca3af); margin:4px 0 0;">Total Bahan Baku</p>
            </div>
            <div style="background:var(--fi-color-gray-800, #fff); border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2); padding:20px; text-align:center;">
                <p style="font-size:28px; font-weight:700; color:#16a34a; margin:0;">{{ $this->getSafeStockCount() }}</p>
                <p style="font-size:12px; color:var(--fi-color-gray-400, #9ca3af); margin:4px 0 0;">Stok Aman</p>
            </div>
            <div style="background:var(--fi-color-gray-800, #fff); border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2); padding:20px; text-align:center;">
                <p style="font-size:28px; font-weight:700; color:#ef4444; margin:0;">{{ $this->getLowStockCount() }}</p>
                <p style="font-size:12px; color:var(--fi-color-gray-400, #9ca3af); margin:4px 0 0;">Stok Menipis</p>
            </div>
        </div>

        {{-- Filter & Search --}}
        <div style="display:flex; align-items:center; gap:12px; padding:16px; background:var(--fi-color-gray-800, #fff); border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2); flex-wrap:wrap;">
            <input
                type="text"
                wire:model.live="search"
                placeholder="Cari bahan baku..."
                style="border:1px solid rgba(255,255,255,0.15); border-radius:8px; padding:6px 12px; font-size:14px; flex:1; min-width:200px; outline:none; background:var(--fi-color-gray-700, #f9fafb); color:var(--fi-color-gray-100, #111827);"
            >
            <select
                wire:model.live="filter"
                style="border:1px solid rgba(255,255,255,0.15); border-radius:8px; padding:6px 12px; font-size:14px; outline:none; background:var(--fi-color-gray-700, #f9fafb); color:var(--fi-color-gray-100, #111827);"
            >
                <option value="all">Semua</option>
                <option value="aman">Stok Aman</option>
                <option value="menipis">Stok Menipis</option>
                <option value="habis">Habis</option>
            </select>
        </div>

        {{-- Tabel Materials --}}
        <div style="background:var(--fi-color-gray-800, #fff); border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 1px 4px rgba(0,0,0,0.2); overflow:hidden;">
            <div style="padding:16px 24px; border-bottom:1px solid rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:space-between;">
                <h2 style="font-weight:600; color:var(--fi-color-gray-100, #374151); margin:0;">Ketersediaan Stok Bahan Baku</h2>
                <span style="font-size:12px; background:rgba(180,140,60,0.2); color:#d4a843; padding:4px 12px; border-radius:999px; font-weight:500;">
                    {{ $this->getMaterials()->count() }} bahan
                </span>
            </div>

            @php $materials = $this->getMaterials(); @endphp

            @if($materials->isEmpty())
                <div style="text-align:center; padding:64px 0; color:var(--fi-color-gray-400, #9ca3af);">
                    <p>Tidak ada bahan baku ditemukan.</p>
                </div>
            @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:14px;">
                    <thead>
                        <tr style="background:rgba(180,140,60,0.15);">
                            <th style="padding:12px 16px; text-align:left; font-weight:600; color:#d4a843;">Nama Bahan</th>
                            <th style="padding:12px 16px; text-align:center; font-weight:600; color:#d4a843;">Satuan</th>
                            <th style="padding:12px 16px; text-align:center; font-weight:600; color:#d4a843;">Stok Saat Ini</th>
                            <th style="padding:12px 16px; text-align:center; font-weight:600; color:#d4a843;">Batas Aman</th>
                            <th style="padding:12px 16px; text-align:center; font-weight:600; color:#d4a843;">Status</th>
                            <th style="padding:12px 16px; text-align:center; font-weight:600; color:#d4a843;">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materials as $i => $material)
                        @php
                            $percent = $material->min_stock > 0
                                ? min(100, round(($material->stock / $material->min_stock) * 100))
                                : 100;
                            $status = $material->stock <= 0 ? 'habis'
                                : ($material->stock <= $material->min_stock ? 'menipis' : 'aman');
                            $statusColor = $status === 'aman' ? '#16a34a' : ($status === 'menipis' ? '#ca8a04' : '#ef4444');
                            $statusBg = $status === 'aman' ? 'rgba(22,163,74,0.15)' : ($status === 'menipis' ? 'rgba(202,138,4,0.15)' : 'rgba(239,68,68,0.15)');
                            $barColor = $status === 'aman' ? '#22c55e' : ($status === 'menipis' ? '#facc15' : '#f87171');
                            $rowBg = $i % 2 === 0 ? 'transparent' : 'rgba(255,255,255,0.03)';
                        @endphp
                        <tr style="background:{{ $rowBg }}; border-top:1px solid rgba(255,255,255,0.07);">
                            <td style="padding:12px 16px; font-weight:600; color:var(--fi-color-gray-100, #1f2937);">{{ $material->name }}</td>
                            <td style="padding:12px 16px; text-align:center; color:var(--fi-color-gray-400, #6b7280);">{{ $material->unit }}</td>
                            <td style="padding:12px 16px; text-align:center; font-weight:700; color:{{ $statusColor }};">
                                {{ number_format($material->stock) }}
                            </td>
                            <td style="padding:12px 16px; text-align:center; color:var(--fi-color-gray-400, #6b7280);">{{ number_format($material->min_stock) }}</td>
                            <td style="padding:12px 16px; text-align:center;">
                                <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600; color:{{ $statusColor }}; background:{{ $statusBg }};">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <div style="flex:1; background:rgba(255,255,255,0.1); border-radius:999px; height:8px;">
                                        <div style="width:{{ $percent }}%; height:8px; border-radius:999px; background:{{ $barColor }};"></div>
                                    </div>
                                    <span style="font-size:12px; color:var(--fi-color-gray-400, #9ca3af); width:32px;">{{ $percent }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
