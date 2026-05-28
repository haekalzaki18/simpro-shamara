<div class="overflow-x-auto">
    @if($orders->isEmpty())
        <p class="text-center text-gray-400 py-8">Tidak ada pesanan minggu ini.</p>
    @else
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr style="background:#c9a84c20">
                <th class="px-3 py-2 text-left border border-gray-200">Hari</th>
                <th class="px-3 py-2 text-left border border-gray-200">Tanggal</th>
                <th class="px-3 py-2 text-left border border-gray-200">Nama Pemesan</th>
                <th class="px-3 py-2 text-left border border-gray-200">Produk</th>
                <th class="px-3 py-2 text-center border border-gray-200">Jumlah</th>
                <th class="px-3 py-2 text-left border border-gray-200">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                @php $itemCount = $order->items->count(); @endphp
                @foreach($order->items as $i => $item)
                <tr class="hover:bg-amber-50 transition">
                    @if($i === 0)
                    <td class="px-3 py-2 border border-gray-200 font-medium" rowspan="{{ $itemCount }}">
                        {{ Carbon\Carbon::parse($order->tanggal_acara)->translatedFormat('l') }}
                    </td>
                    <td class="px-3 py-2 border border-gray-200" rowspan="{{ $itemCount }}">
                        {{ Carbon\Carbon::parse($order->tanggal_acara)->format('d M Y') }}
                    </td>
                    <td class="px-3 py-2 border border-gray-200 font-medium" rowspan="{{ $itemCount }}">
                        {{ $order->nama_pemesan }}
                    </td>
                    @endif
                    <td class="px-3 py-2 border border-gray-200">
                        <span class="font-medium">{{ $item->menu }}</span>
                        @if($item->detail_menu)
                            <br><span class="text-xs text-gray-400">{{ $item->detail_menu }}</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 border border-gray-200 text-center font-bold">
                        {{ number_format($item->jumlah_porsi) }}
                    </td>
                    @if($i === 0)
                    <td class="px-3 py-2 border border-gray-200" rowspan="{{ $itemCount }}">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $order->status === 'selesai' ? 'bg-green-100 text-green-700' :
                               ($order->status === 'proses' ? 'bg-yellow-100 text-yellow-700' :
                               'bg-gray-100 text-gray-600') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    @endif
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
    <p class="text-xs text-gray-400 mt-3">Total: {{ $orders->count() }} pesanan minggu ini.</p>
    @endif
</div>
