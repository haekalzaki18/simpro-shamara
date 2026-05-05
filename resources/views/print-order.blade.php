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
            background-color: #f4f4f4; /* Warna latar belakang luar kertas */
        }

        /* Membungkus konten agar menyerupai ukuran kertas A4 di layar */
        #kertas-pdf {
            max-width: 800px;
            margin: 20px auto;
            padding: 40px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header-container { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
        .header-info { flex-grow: 1; padding-left: 30px; }
        .header-title { font-size: 20pt; font-weight: normal; margin-bottom: 15px; letter-spacing: 1px; }
        
        .info-table { width: 100%; font-size: 11pt; border-collapse: collapse; }
        .info-table td { padding: 4px 0; vertical-align: top; }
        .info-table .col-label { width: 140px; font-weight: bold; }
        .info-table .col-colon { width: 15px; text-align: center; font-weight: bold; }

        .divider { border: 0; border-top: 1px solid #000; border-bottom: 1px solid #000; height: 2px; margin: 20px 0; }

        .item-row { margin-bottom: 25px; }
        .item-header { display: flex; justify-content: space-between; font-size: 13pt; margin-bottom: 5px; }
        .item-name { font-weight: bold; }
        .item-qty { margin-right: 50px; }
        .menu-label { padding-left: 0px; margin-bottom: 5px; font-size: 11pt;}
        .menu-items { padding-left: 15px; font-size: 11pt; }
        .menu-items table { border-collapse: collapse; }
        .menu-items td { padding: 3px 0; }
        .menu-items .num { width: 30px; text-align: right; padding-right: 15px;}

        .footer-signature { margin-top: 60px; text-align: left; font-size: 11pt; }
        
        /* Tombol indikator saat memproses PDF */
        #loading-text { text-align: center; font-size: 18px; color: #d97706; font-weight: bold; padding: 20px; }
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
                    <tr><td class="col-label">PEMESAN</td><td class="col-colon">:</td><td>{{ strtoupper($order->nama_pemesan) }}</td></tr>
                    <tr><td class="col-label">MOBILE PHONE</td><td class="col-colon">:</td><td>{{ $order->nomer_hp ?? '-' }}</td></tr>
                    <tr><td class="col-label">ACARA TANGGAL</td><td class="col-colon">:</td><td>{{ strtoupper(\Carbon\Carbon::parse($order->tanggal_acara)->translatedFormat('l, d F Y')) }}</td></tr>
                    <tr><td class="col-label">TEMPAT ACARA</td><td class="col-colon">:</td><td>: ( {{ $order->tempat_acara }} )</td></tr>
                    <tr><td colspan="3" style="height: 10px;"></td></tr>
                    <tr><td class="col-label">JAM BERANGKAT</td><td class="col-colon">:</td><td>{{ $order->jam_berangkat ? date('H.i', strtotime($order->jam_berangkat)) . ' WIB' : '' }}</td></tr>
                    <tr><td class="col-label">JAM ACARA</td><td class="col-colon">:</td><td>{{ $order->jam_acara ? date('H.i', strtotime($order->jam_acara)) . ' WIB' : '' }}</td></tr>
                </table>
            </div>
        </div>

        <hr class="divider">

        <div class="item-list">
            @forelse($order->items ?? [] as $item)
            <div class="item-row">
                <div class="item-header">
                    <div class="item-name">{{ strtoupper($item->menu) }}</div>
                    <div class="item-qty">{{ $item->jumlah_porsi }} &nbsp;&nbsp;&nbsp; BOX</div>
                </div>
                <div class="menu-label">Menu :</div>
                <div class="menu-items">
                    <table>
                        @php $menus = explode("\n", $item->detail_menu); @endphp
                        @foreach($menus as $index => $m)
                            @if(trim($m) != '')
                            <tr><td class="num">{{ $index + 1 }}</td><td>{{ trim($m) }}</td></tr>
                            @endif
                        @endforeach
                    </table>
                </div>
            </div>
            @empty
            <div class="item-row" style="margin-top: 30px;">
                <p><em>(Belum ada detail menu pesanan yang diinput)</em></p>
            </div>
            @endforelse
        </div>

        <div class="footer-signature">
            <p>Bogor, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <br><br><br><br>
            <p>Dapur shamara</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Mengambil elemen desain kertas kita
            var element = document.getElementById('kertas-pdf');
            
            // Pengaturan PDF
            var opt = {
                margin:       10, // Margin pinggir kertas
                filename:     'Work_Order_{{ $order->nomor_pesanan }}.pdf', // Nama file otomatis
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 }, // Agar hasil PDF tidak pecah/blur
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' } // Kertas A4 Berdiri
            };

            // Proses convert dan download
            html2pdf().set(opt).from(element).save().then(function() {
                // Setelah selesai download, tab browser akan otomatis ditutup dalam 2 detik
                document.getElementById('loading-text').innerHTML = "✅ PDF Berhasil Diunduh! Menutup halaman...";
                setTimeout(function() {
                    window.close();
                }, 2000);
            });
        };
    </script>
</body>
</html>