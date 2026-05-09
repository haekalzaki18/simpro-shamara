<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Shamara Catering</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --gold-dim: #8b6914;
            --green-base: #0d2e0d;
            --green-mid: #1a5c1a;
            --green-light: #2d7a2d;
            --cream: #e8f0e0;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #0d2e0d;
            background-image:
                radial-gradient(ellipse at 0% 0%,    rgba(20,80,20,0.65)   0%, transparent 50%),
                radial-gradient(ellipse at 100% 100%, rgba(10,50,10,0.70)   0%, transparent 50%),
                radial-gradient(ellipse at 75% 8%,   rgba(201,168,76,0.12) 0%, transparent 38%),
                radial-gradient(ellipse at 20% 90%,  rgba(201,168,76,0.08) 0%, transparent 35%);
            color: #e8f0e0;
            overflow-x: hidden;
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='200' height='200' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0;
        }

        body::after {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='70' height='70'%3E%3Cline x1='0' y1='70' x2='70' y2='0' stroke='rgba(201%2C168%2C76%2C0.10)' stroke-width='1.5'/%3E%3Cline x1='0' y1='50' x2='50' y2='0' stroke='rgba(201%2C168%2C76%2C0.05)' stroke-width='0.6'/%3E%3Cline x1='20' y1='70' x2='70' y2='20' stroke='rgba(201%2C168%2C76%2C0.05)' stroke-width='0.6'/%3E%3Ccircle cx='35' cy='35' r='2' fill='rgba(201%2C168%2C76%2C0.13)'/%3E%3Ccircle cx='0' cy='0' r='1.5' fill='rgba(201%2C168%2C76%2C0.09)'/%3E%3Ccircle cx='70' cy='70' r='1.5' fill='rgba(201%2C168%2C76%2C0.09)'/%3E%3Ccircle cx='70' cy='0' r='1.5' fill='rgba(201%2C168%2C76%2C0.09)'/%3E%3Ccircle cx='0' cy='70' r='1.5' fill='rgba(201%2C168%2C76%2C0.09)'/%3E%3Crect x='32' y='32' width='6' height='6' fill='none' stroke='rgba(201%2C168%2C76%2C0.11)' stroke-width='0.7' transform='rotate(45 35 35)'/%3E%3C/svg%3E");
            background-repeat: repeat;
            background-size: 70px 70px;
            pointer-events: none; z-index: 0;
        }

        nav, section, footer { position: relative; z-index: 1; }

        .glow-tr {
            position: fixed; top: -150px; right: -150px;
            width: 550px; height: 550px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,0.13) 0%, transparent 65%);
            pointer-events: none; z-index: 0;
        }
        .glow-bl {
            position: fixed; bottom: -150px; left: -100px;
            width: 450px; height: 450px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,0.09) 0%, transparent 65%);
            pointer-events: none; z-index: 0;
        }

        /* NAVBAR */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 56px;
            background: rgba(6,20,6,0.94);
            border-bottom: 1px solid rgba(201,168,76,0.35);
            backdrop-filter: blur(16px);
            animation: nav-slide-down 0.8s cubic-bezier(0.22,1,0.36,1) both;
        }

        @keyframes nav-slide-down {
            from { opacity: 0; transform: translateY(-100%); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* shimmer gold di bawah navbar */
        nav::after {
            content: '';
            position: absolute; bottom: -1px; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg,
                transparent 0%,
                rgba(201,168,76,0.3) 20%,
                rgba(232,201,122,1) 50%,
                rgba(201,168,76,0.3) 80%,
                transparent 100%
            );
            background-size: 400px 1px;
            animation: shimmer-line 2.5s ease-in-out infinite;
        }

        @keyframes shimmer-line {
            0%   { background-position: -400px 0; }
            100% { background-position: 400px 0; }
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 700;
            color: #e8f0e0; text-decoration: none;
            letter-spacing: 0.04em;
            display: flex; align-items: center; gap: 10px;
        }

        .nav-brand-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--gold); display: inline-block;
            animation: dot-pulse 2s ease-in-out infinite;
        }

        @keyframes dot-pulse {
            0%, 100% { box-shadow: 0 0 4px rgba(201,168,76,0.6), 0 0 0 0 rgba(201,168,76,0.4); }
            50%       { box-shadow: 0 0 14px rgba(201,168,76,1), 0 0 0 7px rgba(201,168,76,0); }
        }

        .nav-links { display: flex; gap: 40px; list-style: none; align-items: center; }

        .nav-links a {
            font-size: 0.85rem; font-weight: 400;
            color: #a8c8a8; text-decoration: none;
            letter-spacing: 0.15em; text-transform: uppercase;
            transition: color 0.2s; position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 50%; width: 0; height: 1px;
            background: var(--gold);
            transition: width 0.3s ease, left 0.3s ease;
        }

        .nav-links a:hover { color: var(--gold-light); }
        .nav-links a:hover::after { width: 100%; left: 0; }

        .nav-links li:last-child a {
            border: 1px solid rgba(201,168,76,0.5);
            padding: 6px 20px;
            color: var(--gold-light);
            letter-spacing: 0.12em;
            transition: all 0.3s;
        }
        .nav-links li:last-child a:hover {
            background: rgba(201,168,76,0.12);
            border-color: var(--gold);
            box-shadow: 0 0 16px rgba(201,168,76,0.35);
        }
        .nav-links li:last-child a::after { display: none; }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: grid; grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 120px 80px 80px; gap: 60px;
        }

        .hero-content { animation: fadeInLeft 1s ease both; }

        .hero-eyebrow {
            display: flex; align-items: center; gap: 12px; margin-bottom: 24px;
        }
        .hero-eyebrow-line { width: 32px; height: 1px; background: var(--gold); }
        .hero-eyebrow span {
            font-size: 0.68rem; letter-spacing: 0.35em;
            text-transform: uppercase; color: var(--gold); font-weight: 400;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 5.5vw, 5rem);
            font-weight: 900; color: var(--gold-light);
            line-height: 1.05; margin-bottom: 8px;
        }

        .hero-title-accent {
            display: flex; align-items: center; gap: 12px; margin-bottom: 32px;
        }
        .title-accent-line {
            height: 2px; width: 48px;
            background: linear-gradient(to right, var(--gold), transparent);
        }
        .title-accent-dot {
            width: 4px; height: 4px; border-radius: 50%;
            background: var(--gold); opacity: 0.7;
        }

        .hero-desc {
            font-size: 1.05rem; line-height: 1.85;
            color: #a0b890; max-width: 500px;
            margin-bottom: 48px; font-weight: 300;
        }
        .hero-desc em { color: var(--gold); font-style: italic; }

        .hero-cta { display: flex; flex-direction: column; gap: 10px; }

        .hero-cta-label {
            font-size: 0.78rem; font-weight: 400;
            color: #6a8a5a; letter-spacing: 0.2em; text-transform: uppercase;
        }

        .btn-register {
            display: inline-block;
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--gold); text-decoration: none;
            border-bottom: 2px solid rgba(201,168,76,0.5);
            padding-bottom: 6px;
            transition: all 0.3s; width: fit-content; position: relative;
        }
        .btn-register::after {
            content: '';
            position: absolute; bottom: -2px; left: 0;
            width: 0; height: 2px; background: var(--gold-light);
            transition: width 0.35s;
        }
        .btn-register:hover { color: var(--gold-light); }
        .btn-register:hover::after { width: 100%; }

        /* HERO IMAGE — outline & glow gold */
        .hero-image {
            display: flex; justify-content: center; align-items: center;
            animation: fadeInRight 1s ease both; position: relative;
        }

        .hero-image::before {
            content: '';
            position: absolute;
            width: 520px; height: 520px; border-radius: 50%;
            border: 1px solid rgba(201,168,76,0.4);
            animation: rotateSlow 20s linear infinite;
        }
        .hero-image::after {
            content: '';
            position: absolute;
            width: 565px; height: 565px; border-radius: 50%;
            border: 1px dashed rgba(201,168,76,0.22);
            animation: rotateSlow 30s linear infinite reverse;
        }

        .hero-image-frame {
            width: 460px; height: 460px;
            border-radius: 50%; overflow: hidden;
            border: 2px solid rgba(201,168,76,0.8);
            box-shadow:
                0 0 0 6px rgba(20,70,20,0.35),
                0 0 28px 8px rgba(201,168,76,0.55),
                0 0 70px 16px rgba(201,168,76,0.28),
                0 0 120px 28px rgba(201,168,76,0.13),
                0 25px 80px rgba(0,0,0,0.6),
                inset 0 0 60px rgba(0,0,0,0.2);
            position: relative; z-index: 2;
            animation: glowPulse 3s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% {
                box-shadow:
                    0 0 0 6px rgba(20,70,20,0.35),
                    0 0 28px 8px rgba(201,168,76,0.55),
                    0 0 70px 16px rgba(201,168,76,0.28),
                    0 0 120px 28px rgba(201,168,76,0.13),
                    0 25px 80px rgba(0,0,0,0.6),
                    inset 0 0 60px rgba(0,0,0,0.2);
            }
            50% {
                box-shadow:
                    0 0 0 6px rgba(20,70,20,0.45),
                    0 0 42px 14px rgba(201,168,76,0.80),
                    0 0 100px 28px rgba(201,168,76,0.42),
                    0 0 160px 40px rgba(201,168,76,0.20),
                    0 25px 80px rgba(0,0,0,0.6),
                    inset 0 0 60px rgba(0,0,0,0.2);
            }
        }

        .hero-image-frame img {
            width: 100%; height: 100%;
            object-fit: cover; object-position: center; display: block;
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        /* KEUNGGULAN */
        .section-keunggulan {
            padding: 100px 80px;
            border-top: 1px solid rgba(201,168,76,0.2);
        }

        .section-eyebrow {
            display: flex; align-items: center; gap: 12px; margin-bottom: 16px;
        }
        .section-eyebrow-line { width: 32px; height: 1px; background: var(--gold); }
        .section-eyebrow span {
            font-size: 0.68rem; letter-spacing: 0.35em;
            text-transform: uppercase; color: var(--gold); font-weight: 400;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 900; color: var(--gold-light);
            line-height: 1.15; margin-bottom: 12px;
        }

        .section-title-accent {
            display: flex; align-items: center; gap: 12px; margin-bottom: 20px;
        }
        .section-accent-line {
            height: 2px; width: 48px;
            background: linear-gradient(to right, var(--gold), transparent);
        }
        .section-accent-dot {
            width: 4px; height: 4px; border-radius: 50%;
            background: var(--gold); opacity: 0.7;
        }

        .section-desc {
            font-size: 1rem; line-height: 1.85; font-weight: 300;
            color: #a0b890; max-width: 560px; margin-bottom: 60px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2px;
        }

        .feature-card {
            padding: 2.5rem 2rem;
            border: 1px solid rgba(201,168,76,0.15);
            position: relative; overflow: hidden;
            transition: border-color 0.35s, background 0.35s;
            cursor: default;
        }

        .feature-card::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 3px; height: 0;
            background: linear-gradient(to bottom, var(--gold), transparent);
            transition: height 0.45s ease;
        }

        .feature-card:hover {
            border-color: rgba(201,168,76,0.45);
            background: rgba(201,168,76,0.04);
        }
        .feature-card:hover::before { height: 100%; }

        .feature-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem; font-weight: 900;
            color: rgba(201,168,76,0.18);
            line-height: 1; margin-bottom: 1rem;
            transition: color 0.35s;
        }
        .feature-card:hover .feature-number { color: rgba(201,168,76,0.4); }

        .feature-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; color: var(--gold-light);
            margin-bottom: 0.75rem; font-weight: 700;
        }

        .feature-desc {
            font-size: 0.88rem; line-height: 1.8;
            color: #aac897; font-weight: 300;
        }

        /* GALERI */
        .section-galeri {
            padding: 100px 80px;
            border-top: 1px solid rgba(201,168,76,0.2);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: 220px 220px;
            gap: 8px;
            margin-top: 60px;
        }

        .gallery-item {
            background: rgba(8,28,8,0.8);
            border: 1px solid rgba(201,168,76,0.12);
            overflow: hidden; position: relative;
            transition: border-color 0.35s;
            display: flex; align-items: center; justify-content: center;
        }

        .gallery-item.wide { grid-column: span 2; }

        .gallery-item:hover { border-color: rgba(201,168,76,0.55); }

        .gallery-item img {
            width: 100%; height: 100%;
            object-fit: cover; display: block;
            transition: transform 0.5s ease;
        }
        .gallery-item:hover img { transform: scale(1.05); }

        .gallery-placeholder {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 0.75rem;
        }
        .gallery-placeholder-icon { font-size: 2.2rem; opacity: 0.45; }
        .gallery-placeholder-label {
            font-size: 0.62rem; letter-spacing: 0.25em;
            text-transform: uppercase; color: rgba(201,168,76,0.4);
        }

        .gallery-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(5,18,5,0.9) 0%, transparent 60%);
            display: flex; align-items: flex-end;
            padding: 1.25rem 1.5rem;
            opacity: 0; transition: opacity 0.35s;
        }
        .gallery-item:hover .gallery-overlay { opacity: 1; }

        .gallery-caption {
            font-size: 0.68rem; letter-spacing: 0.25em;
            text-transform: uppercase; color: var(--gold-light);
        }

        /* FOOTER */
        footer {
            border-top: 1px solid rgba(201,168,76,0.2);
            padding: 2.5rem 80px;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; color: var(--gold-light);
            display: flex; align-items: center; gap: 8px;
        }
        .footer-tagline {
            font-size: 0.65rem; letter-spacing: 0.25em;
            text-transform: uppercase; color: var(--gold-dim); margin-top: 4px;
        }

        .footer-links { display: flex; gap: 2rem; }
        .footer-links a {
            font-size: 0.72rem; letter-spacing: 0.15em;
            text-transform: uppercase; color: var(--gold-dim);
            text-decoration: none; transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--gold-light); }

        .footer-copy {
            width: 100%;
            font-size: 0.65rem; letter-spacing: 0.1em;
            color: rgba(139,105,20,0.5); text-align: center;
            border-top: 1px solid rgba(201,168,76,0.08);
            padding-top: 1.25rem; margin-top: 0.5rem;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            nav { padding: 16px 24px; }
            .hero {
                grid-template-columns: 1fr;
                padding: 100px 24px 60px; text-align: center;
            }
            .hero-image { order: -1; }
            .hero-image::before { width: 320px; height: 320px; }
            .hero-image::after  { width: 360px; height: 360px; }
            .hero-image-frame   { width: 280px; height: 280px; }
            .btn-register       { font-size: 1.3rem; }
            .hero-cta           { align-items: center; }
            .hero-eyebrow       { justify-content: center; }
            .hero-title-accent  { justify-content: center; }

            .section-keunggulan,
            .section-galeri { padding: 60px 24px; }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto;
            }
            .gallery-item.wide { grid-column: span 2; }

            footer { padding: 2rem 24px; }
        }
    </style>
</head>
<body>

<div class="glow-tr"></div>
<div class="glow-bl"></div>

<nav>
    <a href="/" class="nav-brand">
        <span class="nav-brand-dot"></span>
        Dapur Shamara
    </a>
    <ul class="nav-links">
        <li><a href="/contact">Contact</a></li>
        <li><a href="/admin/login">Login</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-eyebrow">
            <div class="hero-eyebrow-line"></div>
            <span>Est. 2018 · The Power of Taste</span>
        </div>

        <h1 class="hero-title">Dapur Shamara<br>Catering</h1>

        <div class="hero-title-accent">
            <div class="title-accent-line"></div>
            <div class="title-accent-dot"></div>
        </div>

        <p class="hero-desc">
            Dapur Shamara Catering menghadirkan hidangan berkualitas premium dengan standar kebersihan tinggi dan pemilihan bahan terbaik. Setiap menu diolah dengan teknik profesional untuk menghasilkan cita rasa yang kuat, konsisten, dan berkarakter—mewujudkan komitmen kami dalam <em>The Power of Taste</em>.
        </p>

        <div class="hero-cta">
            <span class="hero-cta-label">Belum punya akun?</span>
            <a href="/admin/register" class="btn-register">Register</a>
        </div>
    </div>

    <div class="hero-image">
        <div class="hero-image-frame">
            <img src="{{ asset('images/hero-catering.jpg') }}" alt="Dapur Shamara Catering">
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="section-keunggulan" id="keunggulan">
    <div class="section-eyebrow">
        <div class="section-eyebrow-line"></div>
        <span>Keunggulan Kami</span>
    </div>

    <h2 class="section-title">Mengapa Memilih<br>Dapur Shamara?</h2>

    <div class="section-title-accent">
        <div class="section-accent-line"></div>
        <div class="section-accent-dot"></div>
    </div>

    <p class="section-desc">
        Kami tidak sekadar menyajikan makanan—kami menghadirkan pengalaman kuliner yang tak terlupakan. Setiap detail diperhatikan dengan seksama untuk memastikan kepuasan Anda di setiap momen spesial.
    </p>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-number">01</div>
            <div class="feature-title">Chef Berpengalaman</div>
            <p class="feature-desc">Tim chef profesional kami memiliki pengalaman lebih dari 10 tahun di industri kuliner premium. Setiap hidangan dibuat dengan keahlian dan dedikasi penuh.</p>
        </div>
        <div class="feature-card">
            <div class="feature-number">02</div>
            <div class="feature-title">Bahan Segar Pilihan</div>
            <p class="feature-desc">Kami hanya menggunakan bahan-bahan segar berkualitas tinggi yang dipilih langsung setiap harinya. Tidak ada kompromi dalam hal kesegaran dan kualitas.</p>
        </div>
        <div class="feature-card">
            <div class="feature-number">03</div>
            <div class="feature-title">Standar Kebersihan Tinggi</div>
            <p class="feature-desc">Dapur kami memenuhi standar kebersihan internasional. Setiap proses persiapan makanan dilakukan dengan protokol higienitas yang ketat dan terstandar.</p>
        </div>
        <div class="feature-card">
            <div class="feature-number">04</div>
            <div class="feature-title">Layanan Tepat Waktu</div>
            <p class="feature-desc">Kami berkomitmen untuk selalu hadir dan siap melayani sesuai jadwal yang telah disepakati. Ketepatan waktu adalah bagian dari profesionalisme kami.</p>
        </div>
    </div>
</section>

<!-- GALERI -->
<section class="section-galeri" id="galeri">
    <div class="section-eyebrow">
        <div class="section-eyebrow-line"></div>
        <span>Momen Berharga</span>
    </div>

    <h2 class="section-title">Galeri<br>Acara Kami</h2>

    <div class="section-title-accent">
        <div class="section-accent-line"></div>
        <div class="section-accent-dot"></div>
    </div>

    <p class="section-desc">
        Setiap acara adalah cerita tersendiri. Lihat bagaimana kami menghadirkan pengalaman kuliner terbaik di berbagai momen spesial klien kami.
    </p>

    <div class="gallery-grid">
        <div class="gallery-item wide">
            {{-- <img src="{{ asset('images/gallery/gallery-1.jpg') }}" alt="Prasmanan Premium"> --}}
            <div class="gallery-placeholder">
                <div class="gallery-placeholder-icon">🍛</div>
                <div class="gallery-placeholder-label">Prasmanan Premium</div>
            </div>
            <div class="gallery-overlay"><span class="gallery-caption">Prasmanan Premium</span></div>
        </div>
        <div class="gallery-item">
            {{-- <img src="{{ asset('images/gallery/gallery-2.jpg') }}" alt="Wedding"> --}}
            <div class="gallery-placeholder">
                <div class="gallery-placeholder-icon">💍</div>
                <div class="gallery-placeholder-label">Wedding</div>
            </div>
            <div class="gallery-overlay"><span class="gallery-caption">Wedding</span></div>
        </div>
        <div class="gallery-item">
            {{-- <img src="{{ asset('images/gallery/gallery-3.jpg') }}" alt="Birthday"> --}}
            <div class="gallery-placeholder">
                <div class="gallery-placeholder-icon">🎂</div>
                <div class="gallery-placeholder-label">Birthday</div>
            </div>
            <div class="gallery-overlay"><span class="gallery-caption">Birthday</span></div>
        </div>
        <div class="gallery-item">
            {{-- <img src="{{ asset('images/gallery/gallery-4.jpg') }}" alt="BBQ Grill"> --}}
            <div class="gallery-placeholder">
                <div class="gallery-placeholder-icon">🍖</div>
                <div class="gallery-placeholder-label">BBQ Grill</div>
            </div>
            <div class="gallery-overlay"><span class="gallery-caption">BBQ Grill</span></div>
        </div>
        <div class="gallery-item">
            {{-- <img src="{{ asset('images/gallery/gallery-5.jpg') }}" alt="Salad Bar"> --}}
            <div class="gallery-placeholder">
                <div class="gallery-placeholder-icon">🥗</div>
                <div class="gallery-placeholder-label">Salad Bar</div>
            </div>
            <div class="gallery-overlay"><span class="gallery-caption">Salad Bar</span></div>
        </div>
        <div class="gallery-item wide">
            {{-- <img src="{{ asset('images/gallery/gallery-6.jpg') }}" alt="Corporate Event"> --}}
            <div class="gallery-placeholder">
                <div class="gallery-placeholder-icon">🎪</div>
                <div class="gallery-placeholder-label">Corporate Event</div>
            </div>
            <div class="gallery-overlay"><span class="gallery-caption">Corporate Event</span></div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div>
        <div class="footer-brand">
            <span class="nav-brand-dot"></span>
            Dapur Shamara
        </div>
        <div class="footer-tagline">The Power of Taste · Est. 2018</div>
    </div>
    <div class="footer-links">
        <a href="#keunggulan">Keunggulan</a>
        <a href="#galeri">Galeri</a>
        <a href="/contact">Kontak</a>
        <a href="/admin/login">Login</a>
    </div>
    <div class="footer-copy">© 2025 Dapur Shamara Catering. All rights reserved.</div>
</footer>

</body>
</html>