<x-filament-panels::page>
    <div class="space-y-4">

        {{-- Filter Minggu --}}
        <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
            <label class="text-sm font-medium text-gray-600">Pilih Minggu:</label>
            <input
                type="week"
                wire:model.live="selectedWeek"
                class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                value="{{ Carbon\Carbon::parse($this->selectedWeek)->format('Y-\WW') }}"
            >
            <span class="text-sm text-gray-400">
                {{ Carbon\Carbon::parse($this->selectedWeek)->startOfWeek()->format('d M') }} -
                {{ Carbon\Carbon::parse($this->selectedWeek)->endOfWeek()->format('d M Y') }}
            </span>
        </div>

        {{-- Tabel Pesanan --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-semibold text-gray-700">Detail Pesanan Mingguan</h2>
                <span class="text-xs bg-amber-100 text-amber-700 px-3 py-1 rounded-full font-medium">
                    {{ $this->getOrders()->count() }} pesanan · {{ number_format($this->getTotalPorsi()) }} porsi
                </span>
            </div>

            @php $orders = $this->getOrders(); @endphp

            @if($orders->isEmpty())
                <div class="text-center py-16 text-gray-400">
                    <x-heroicon-o-inbox class="w-12 h-12 mx-auto mb-3 opacity-40"/>
                    <p>Tidak ada pesanan pada minggu ini.</p>
                </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-amber-50 text-amber-800">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Hari</th>
                            <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold">Nama Pemesan</th>
                            <th class="px-4 py-3 text-left font-semibold">Produk</th>
                            <th class="px-4 py-3 text-center font-semibold">Jumlah Porsi</th>
                            <th class="px-4 py-3 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($orders as $order)
                            @php $itemCount = $order->items->count(); @endphp
                            @foreach($order->items as $i => $item)
                            <tr class="hover:bg-amber-50/50 transition">
                                @if($i === 0)
                                <td class="px-4 py-3 font-medium text-gray-600" rowspan="{{ $itemCount }}">
                                    {{ Carbon\Carbon::parse($order->tanggal_acara)->locale('id')->translatedFormat('l') }}
                                </td>
                                <td class="px-4 py-3 text-gray-600" rowspan="{{ $itemCount }}">
                                    {{ Carbon\Carbon::parse($order->tanggal_acara)->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-800" rowspan="{{ $itemCount }}">
                                    {{ $order->nama_pemesan }}
                                </td>
                                @endif
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-800">{{ $item->menu }}</span>
                                    @if($item->detail_menu)
                                        <br><span class="text-xs text-gray-400">{{ $item->detail_menu }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-amber-700">
                                    {{ number_format($item->jumlah_porsi) }}
                                </td>
                                @if($i === 0)
                                <td class="px-4 py-3" rowspan="{{ $itemCount }}">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        {{ $order->status === 'selesai' ? 'bg-green-100 text-green-700' :
                                           ($order->status === 'proses' ? 'bg-yellow-100 text-yellow-700' :
                                           'bg-gray-100 text-gray-500') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
