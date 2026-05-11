<div>
    <button
        wire:click="openModal"
        style="background:none;border:1px solid rgba(201,168,76,0.4);border-radius:6px;color:#c9a84c;font-size:0.7rem;letter-spacing:0.1em;padding:4px 10px;cursor:pointer;transition:all 0.2s;"
        onmouseover="this.style.background='rgba(201,168,76,0.15)'"
        onmouseout="this.style.background='none'"
    >
        👁 Lihat Detail
    </button>

    @if($showModal)
    <div
        style="position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.7);display:flex;align-items:center;justify-content:center;"
        wire:click.self="closeModal"
    >
        <div style="background:#0d1a0f;border:1px solid rgba(201,168,76,0.3);border-radius:12px;padding:2rem;width:90%;max-width:750px;max-height:80vh;overflow-y:auto;position:relative;">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;border-bottom:1px solid rgba(201,168,76,0.2);padding-bottom:1rem;">
                <h2 style="color:#c9a84c;font-size:1rem;letter-spacing:0.15em;text-transform:uppercase;margin:0;">Detail Pesanan Per Status</h2>
                <button wire:click="closeModal" style="background:none;border:none;color:#c8b89a;font-size:1.5rem;cursor:pointer;line-height:1;">×</button>
            </div>

            @foreach([
                'on_going'    => ['label' => 'On Going',    'color' => '#c9a84c'],
                'in_progress' => ['label' => 'In Progress', 'color' => '#4a8a55'],
                'done'        => ['label' => 'Done',        'color' => '#2d5a35'],
            ] as $status => $info)
            <div style="margin-bottom:1.5rem;">
                <h3 style="color:{{ $info['color'] }};font-size:0.85rem;font-weight:600;margin-bottom:0.5rem;">
                    {{ $info['label'] }}
                    <span style="color:#6a5a3a;font-weight:normal;">({{ $orders->get($status, collect())->count() }} pesanan)</span>
                </h3>

                @if($orders->get($status, collect())->count() > 0)
                <table style="width:100%;font-size:0.8rem;border-collapse:collapse;">
                    <thead>
                        <tr style="border-bottom:1px solid rgba(201,168,76,0.3);">
                            <th style="text-align:left;padding:6px 8px;color:#c9a84c;font-weight:600;">No. Pesanan</th>
                            <th style="text-align:left;padding:6px 8px;color:#c9a84c;font-weight:600;">Nama Pemesan</th>
                            <th style="text-align:left;padding:6px 8px;color:#c9a84c;font-weight:600;">Tanggal Acara</th>
                            <th style="text-align:left;padding:6px 8px;color:#c9a84c;font-weight:600;">Tempat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders->get($status, collect()) as $order)
                        <tr style="border-bottom:1px solid rgba(201,168,76,0.08);">
                            <td style="padding:6px 8px;color:#c8b89a;">{{ $order->nomor_pesanan }}</td>
                            <td style="padding:6px 8px;color:#c8b89a;">{{ $order->nama_pemesan }}</td>
                            <td style="padding:6px 8px;color:#c8b89a;">{{ $order->tanggal_acara }}</td>
                            <td style="padding:6px 8px;color:#c8b89a;">{{ $order->tempat_acara }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p style="color:#6a5a3a;font-style:italic;font-size:0.8rem;">Tidak ada pesanan.</p>
                @endif
            </div>
            @endforeach

        </div>
    </div>
    @endif
</div>