<x-filament-widgets::chart-widget
    :widget="$this"
    :chart-data="$this->getCachedData()"
>
    {{-- MODAL DETAIL --}}
    <x-filament::modal id="status-detail" width="2xl">
        <x-slot name="heading">
            Detail Pesanan Per Status
        </x-slot>

        <div class="space-y-6">
            @foreach([
                'on_going'    => ['label' => 'On Going',    'color' => 'text-yellow-500'],
                'in_progress' => ['label' => 'In Progress', 'color' => 'text-green-500'],
                'done'        => ['label' => 'Done',        'color' => 'text-green-800'],
            ] as $status => $info)
                <div>
                    <h3 class="font-semibold text-sm mb-2 {{ $info['color'] }}">
                        {{ $info['label'] }}
                        <span class="text-gray-400 font-normal">
                            ({{ count($detailOrders[$status] ?? []) }} pesanan)
                        </span>
                    </h3>

                    @if(!empty($detailOrders[$status]))
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-1 px-2 font-semibold">No. Pesanan</th>
                                    <th class="text-left py-1 px-2 font-semibold">Nama Pemesan</th>
                                    <th class="text-left py-1 px-2 font-semibold">Tanggal Acara</th>
                                    <th class="text-left py-1 px-2 font-semibold">Tempat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detailOrders[$status] as $order)
                                    <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                        <td class="py-1 px-2">{{ $order['nomor_pesanan'] }}</td>
                                        <td class="py-1 px-2">{{ $order['nama_pemesan'] }}</td>
                                        <td class="py-1 px-2">{{ $order['tanggal_acara'] }}</td>
                                        <td class="py-1 px-2">{{ $order['tempat_acara'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-400 text-sm italic">Tidak ada pesanan.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </x-filament::modal>

</x-filament-widgets::chart-widget>