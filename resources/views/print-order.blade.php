@php
    use App\Models\Product;
    use Carbon\Carbon;

    $order->loadMissing('items');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan - {{ $order->nomor_pesanan }}</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        #kertas-pdf {
            max-width: 800px;
            margin: 20px auto;
            padding: 40px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .header-info {
            flex-grow: 1;
            padding-left: 30px;
        }

        .header-title {
            font-size: 20pt;
            font-weight: normal;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .info-table {
            width: 100%;
            font-size: 11pt;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .info-table .col-label {
            width: 140px;
            font-weight: bold;
        }

        .info-table .col-colon {
            width: 15px;
            text-align: center;
            font-weight: bold;
        }

        .divider {
            border: 0;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
            margin: 20px 0;
        }

        .item-row {
            margin-bottom: 25px;
        }

        .item-header {
            display: flex;
            justify-content: space-between;
            font-size: 13pt;
            margin-bottom: 5px;
        }

        .item-name {
            font-weight: bold;
        }

        .item-qty {
            margin-right: 50px;
        }

        .menu-label {
            padding-left: 0;
            margin-bottom: 5px;
            font-size: 11pt;
        }

        .menu-items {
            padding-left: 15px;
            font-size: 11pt;
        }

        .menu-items table {
            border-collapse: collapse;
        }

        .menu-items td {
            padding: 3px 0;
            vertical-align: top;
        }

        .menu-items .num {
            width: 30px;
            text-align: right;
            padding-right: 15px;
        }

        .catatan {
            margin-top: 8px;
            padding-left: 0;
            font-size: 10.5pt;
        }

        .footer-signature {
            margin-top: 60px;
            text-align: left;
            font-size: 11pt;
        }

        #loading-text {
            text-align: center;
            font-size: 18px;
            color: #d97706;
            font-weight: bold;
            padding: 20px;
        }
    </style>
</head>

<body>

<div id="loading-text">Menyiapkan dan Mengunduh PDF... Mohon Tunggu ⏳</div>

<div id="kertas-pdf">
    <div class="header-container">
        <img src="{{ asset('logo-shamara.png') }}" style="width: 180px; height: auto; object-fit: contain; margin-right: 20px;">

        <div class="header-info">
            <div class="header-title">DAFTAR PESANAN</div>

            <table class="info-table">
                <tr>
                    <td class="col-label">PEMESAN</td>
                    <td class="col-colon">:</td>
                    <td>{{ strtoupper($order->nama_pemesan ?? '-') }}</td>
                </tr>

                <tr>
                    <td class="col-label">MOBILE PHONE</td>
                    <td class="col-colon">:</td>
                    <td>{{ $order->nomer_hp ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="col-label">ACARA TANGGAL</td>
                    <td class="col-colon">:</td>
                    <td>
                        {{ $order->tanggal_acara ? strtoupper(Carbon::parse($order->tanggal_acara)->translatedFormat('l, d F Y')) : '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="col-label">TEMPAT ACARA</td>
                    <td class="col-colon">:</td>
                    <td>{{ $order->tempat_acara ?? '-' }}</td>
                </tr>

                <tr>
                    <td colspan="3" style="height: 10px;"></td>
                </tr>

                <tr>
                    <td class="col-label">JAM BERANGKAT</td>
                    <td class="col-colon">:</td>
                    <td>{{ $order->jam_berangkat ? date('H.i', strtotime($order->jam_berangkat)) . ' WIB' : '-' }}</td>
                </tr>

                <tr>
                    <td class="col-label">JAM ACARA</td>
                    <td class="col-colon">:</td>
                    <td>{{ $order->jam_acara ? date('H.i', strtotime($order->jam_acara)) . ' WIB' : '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <hr class="divider">

    <div class="item-list">
        @forelse($order->items ?? [] as $item)
            @php
                $product = Product::query()
                    ->where('name', $item->menu)
                    ->with('menus')
                    ->first();

                $menus = $product?->menus ?? collect();

                $detailMenu = trim((string) ($item->detail_menu ?? ''));
                $showCatatan = $detailMenu !== '' && $detailMenu !== '-';
            @endphp

            <div class="item-row">
                <div class="item-header">
                    <div class="item-name">{{ strtoupper($item->menu ?? '-') }}</div>
                    <div class="item-qty">{{ $item->jumlah_porsi ?? 0 }} &nbsp;&nbsp;&nbsp; BOX</div>
                </div>

                <div class="menu-label">Menu :</div>

                <div class="menu-items">
                    <table>
                        @if($menus->count() > 0)
                            @foreach($menus as $index => $menu)
                                <tr>
                                    <td class="num">{{ $index + 1 }}</td>
                                    <td>{{ $menu->name }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="num">1</td>
                                <td>{{ $item->menu ?? '-' }}</td>
                            </tr>
                        @endif
                    </table>
                </div>

                @if($showCatatan)
                    <div class="catatan">
                        <strong>Catatan:</strong> {{ $detailMenu }}
                    </div>
                @endif
            </div>
        @empty
            <div class="item-row" style="margin-top: 30px;">
                <p><em>(Belum ada detail menu pesanan yang diinput)</em></p>
            </div>
        @endforelse
    </div>

    <div class="footer-signature">
        <p>Bogor, {{ Carbon::now()->translatedFormat('d F Y') }}</p>
        <br><br><br><br>
        <p>Dapur Shamara</p>
    </div>
</div>

<script>
    window.onload = function() {
        var element = document.getElementById('kertas-pdf');

        var opt = {
            margin: 10,
            filename: 'Work_Order_{{ $order->nomor_pesanan }}.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).save().then(function() {
            document.getElementById('loading-text').innerHTML = "✅ PDF Berhasil Diunduh! Menutup halaman...";
            setTimeout(function() {
                window.close();
            }, 2000);
        });
    };
</script>

</body>
</html>