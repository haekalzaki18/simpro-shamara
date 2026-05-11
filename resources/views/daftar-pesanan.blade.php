<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Dapur Shamara</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green: #0f670b;
            --green-dark: #0a4d07;
            --cream: #faf8f3;
            --border: #e5e7eb;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: var(--cream);
            color: #111;
        }

        /* NAVBAR (logged in) */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 48px;
            background: #fff;
            border-bottom: 2px solid var(--green);
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: #111;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 36px;
            list-style: none;
        }

        .nav-links a {
            font-size: 0.95rem;
            font-weight: 700;
            color: #111;
            text-decoration: none;
            letter-spacing: 0.04em;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--green); }

        /* MAIN */
        main {
            max-width: 900px;
            margin: 48px auto;
            padding: 0 24px 80px;
        }

        /* SECTION HEADER INFO */
        .order-header {
            display: flex;
            align-items: flex-start;
            gap: 32px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 36px;
        }

        .order-logo img {
            width: 120px;
        }

        .order-logo-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 2px solid var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f7f0;
        }

        .order-logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--green);
            text-align: center;
            line-height: 1.3;
        }

        .order-info-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #111;
            margin-bottom: 20px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .info-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 10px 16px;
            align-items: center;
        }

        .info-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: #444;
            white-space: nowrap;
        }

        .info-input {
            width: 100%;
            padding: 10px 18px;
            border-radius: 50px;
            border: 1px solid #d1d5db;
            background: #fff;
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            color: #333;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .info-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(15,103,11,0.12);
        }

        .info-input::placeholder { color: #bbb; }

        /* MENU SECTIONS */
        .menu-section {
            border-top: 1px solid var(--border);
            padding-top: 24px;
            margin-bottom: 24px;
        }

        .menu-row {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 16px;
            align-items: start;
            margin-bottom: 16px;
        }

        .menu-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: #444;
            margin-bottom: 8px;
        }

        .menu-input {
            width: 100%;
            padding: 10px 18px;
            border-radius: 50px;
            border: 1px solid #d1d5db;
            background: #fff;
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            color: #333;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .menu-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(15,103,11,0.12);
        }

        .menu-input::placeholder { color: #bbb; }

        .detail-textarea {
            width: 100%;
            padding: 14px 18px;
            border-radius: 16px;
            border: 1px solid #d1d5db;
            background: #fff;
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            color: #333;
            outline: none;
            resize: vertical;
            min-height: 120px;
            transition: border-color 0.2s, box-shadow 0.2s;
            grid-column: 1 / -1;
        }

        .detail-textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(15,103,11,0.12);
        }

        .detail-textarea::placeholder { color: #bbb; }

        /* FOOTER FORM */
        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 16px;
        }

        .date-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .date-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: #444;
        }

        .date-input {
            padding: 10px 18px;
            border-radius: 50px;
            border: 1px solid #d1d5db;
            background: #fff;
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
        }

        .date-input:focus { border-color: var(--green); }

        .btn-submit {
            padding: 13px 60px;
            border: none;
            border-radius: 50px;
            background: var(--green);
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            letter-spacing: 0.04em;
        }

        .btn-submit:hover { background: var(--green-dark); transform: translateY(-1px); }

        @media (max-width: 700px) {
            main { padding: 0 16px 60px; }
            nav { padding: 12px 16px; }
            .order-header { flex-direction: column; gap: 16px; }
            .menu-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">Dapur Shamara</a>
    <ul class="nav-links">
        <li><a href="/market">Market</a></li>
        <li><a href="/production">Production</a></li>
        <li><a href="/inventory">Inventory</a></li>
        <li><a href="/report">Report</a></li>
        <li><a href="/admin">Admin</a></li>
    </ul>
</nav>

<main>
    <form method="POST" action="{{ route('pesanan.store') }}">
        @csrf

        {{-- Header Info --}}
        <div class="order-header">
            <div class="order-logo">
                @if(file_exists(public_path('images/logo_shamara.png')))
                    <img src="{{ asset('images/logo_shamara.png') }}" alt="Dapur Shamara">
                @else
                    <div class="order-logo-placeholder">
                        <div class="order-logo-text">DAPUR<br>SHAMARA</div>
                    </div>
                @endif
            </div>

            <div style="flex:1;">
                <div class="order-info-title">Daftar Pesanan</div>
                <div class="info-grid">
                    <span class="info-label">Nama Pemesan :</span>
                    <input type="text" name="nama_pemesan" class="info-input" placeholder="Input text here" value="{{ old('nama_pemesan') }}" required>

                    <span class="info-label">Nomer Pemesan :</span>
                    <input type="text" name="nomer_pemesan" class="info-input" placeholder="Input text here" value="{{ old('nomer_pemesan') }}">

                    <span class="info-label">Acara Tanggal :</span>
                    <input type="date" name="acara_tanggal" class="info-input" value="{{ old('acara_tanggal') }}">

                    <span class="info-label">Tempat Acara :</span>
                    <input type="text" name="tempat_acara" class="info-input" placeholder="Input text here" value="{{ old('tempat_acara') }}">

                    <span class="info-label">Jam Berangkat :</span>
                    <input type="time" name="jam_berangkat" class="info-input" value="{{ old('jam_berangkat') }}">

                    <span class="info-label">Jam Acara :</span>
                    <input type="time" name="jam_acara" class="info-input" value="{{ old('jam_acara') }}">
                </div>
            </div>
        </div>

        {{-- Menu 1 --}}
        <div class="menu-section">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:12px;">
                <div>
                    <div class="menu-label">Menu :</div>
                    <input type="text" name="menu_1" class="menu-input" placeholder="Input text here" value="{{ old('menu_1') }}">
                </div>
                <div>
                    <div class="menu-label">Jumlah (Porsi) :</div>
                    <input type="number" name="jumlah_1" class="menu-input" placeholder="Input text here" value="{{ old('jumlah_1') }}">
                </div>
            </div>
            <div>
                <div class="menu-label">Detail Menu :</div>
                <textarea name="detail_1" class="detail-textarea" placeholder="Input text here">{{ old('detail_1') }}</textarea>
            </div>
        </div>

        {{-- Menu 2 --}}
        <div class="menu-section">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:12px;">
                <div>
                    <div class="menu-label">Menu :</div>
                    <input type="text" name="menu_2" class="menu-input" placeholder="Input text here" value="{{ old('menu_2') }}">
                </div>
                <div>
                    <div class="menu-label">Jumlah (Porsi) :</div>
                    <input type="number" name="jumlah_2" class="menu-input" placeholder="Input text here" value="{{ old('jumlah_2') }}">
                </div>
            </div>
            <div>
                <div class="menu-label">Detail Menu :</div>
                <textarea name="detail_2" class="detail-textarea" placeholder="Input text here">{{ old('detail_2') }}</textarea>
            </div>
        </div>

        {{-- Footer --}}
        <div class="form-footer">
            <div class="date-group">
                <span class="date-label">Tanggal :</span>
                <input type="date" name="tanggal" class="date-input" value="{{ old('tanggal', date('Y-m-d')) }}">
            </div>
            <button type="submit" class="btn-submit">Submit</button>
        </div>

    </form>
</main>

</body>
</html>
