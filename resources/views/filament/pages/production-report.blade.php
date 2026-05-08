<x-filament-panels::page>
    {{-- Filter --}}
    <div class="flex gap-3 mb-6">
        <button wire:click="$set('filter', 'week')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition
                {{ $filter === 'week' ? 'bg-primary-600 text-white' : 'bg-white border text-gray-600 hover:bg-gray-50' }}">
            Minggu Ini
        </button>
        <button wire:click="$set('filter', 'month')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition
                {{ $filter === 'month' ? 'bg-primary-600 text-white' : 'bg-white border text-gray-600 hover:bg-gray-50' }}">
            Bulan Ini
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-400 uppercase tracking-wide">Total Produksi</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $this->getProductions()->count() }} sesi</p>
        </div>
        <div class="bg-amber-50 rounded-xl p-5 border border-amber-100 shadow-sm">
            <p class="text-xs text-amber-500 uppercase tracking-wide">Total Over-production</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $this->getTotalWaste() }} porsi</p>
            <p class="text-xs text-amber-400 mt-1">food waste terdeteksi</p>
        </div>
        <div class="bg-red-50 rounded-xl p-5 border border-red-100 shadow-sm">
            <p class="text-xs text-red-400 uppercase tracking-wide">Total Deficit</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $this->getTotalDeficit() }} porsi</p>
            <p class="text-xs text-red-400 mt-1">pesanan berisiko tidak terpenuhi</p>
        </div>
    </div>

    {{-- Tabel Detail --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Target</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">+Toleransi</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Realisasi</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Selisih</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($this->getProductions() as $production)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-600">
                        {{ $production->production_date->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $production->product->name ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-right text-gray-600">
                        {{ number_format($production->target_porsi) }}
                    </td>
                    <td class="px-4 py-3 text-right text-amber-600 font-medium">
                        {{ number_format($production->target_dengan_toleransi) }}
                    </td>
                    <td class="px-4 py-3 text-right text-gray-800 font-medium">
                        {{ $production->realisasi_porsi ? number_format($production->realisasi_porsi) : '-' }}
                    </td>
                    <td class="px-4 py-3 text-right font-semibold
                        {{ $production->selisih > 0 ? 'text-amber-500' : ($production->selisih < 0 ? 'text-red-500' : 'text-green-600') }}">
                        {{ $production->realisasi_porsi ? ($production->selisih > 0 ? '+' : '') . number_format($production->selisih) : '-' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($production->status_waste === 'over')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">⚠ Over</span>
                        @elseif($production->status_waste === 'deficit')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">🔴 Deficit</span>
                        @elseif($production->status_waste === 'normal')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">✅ Normal</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">— Pending</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                        Belum ada data produksi untuk periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>