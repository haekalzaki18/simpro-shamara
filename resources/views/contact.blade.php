<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Dapur Shamara</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green: #0f670b;
            --green-dark: #0a4d07;
        }

        body {
            font-family: 'Lato', sans-serif;
            min-height: 100vh;
            position: relative;
        }

        .bg {
            position: fixed;
            inset: 0;
            background: url('{{ asset("images/hero-catering.jpg") }}') center/cover no-repeat;
            background-color: #3a5a3a;
        }

        .bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.5);
        }

        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 48px;
            border-bottom: 2px solid var(--green);
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: #a5d6a0; }

        .contact-wrapper {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 120px 80px 80px;
            animation: fadeUp 0.8s ease both;
        }

        .contact-sub {
            font-size: 1rem;
            font-weight: 700;
            color: rgba(255,255,255,0.7);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .contact-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            color: #fff;
            margin-bottom: 16px;
        }

        .contact-desc {
            font-size: 1rem;
            color: rgba(255,255,255,0.75);
            max-width: 500px;
            line-height: 1.7;
            margin-bottom: 56px;
        }

        .contact-items {
            display: flex;
            flex-direction: column;
            gap: 0;
            max-width: 600px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.25);
        }

        .contact-item:last-child { border-bottom: none; }

        .contact-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-icon svg {
            width: 36px;
            height: 36px;
            stroke: #fff;
            fill: none;
            stroke-width: 1.8;
        }

        .contact-text {
            font-size: 1.15rem;
            color: #fff;
            font-weight: 400;
            letter-spacing: 0.01em;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .contact-wrapper { padding: 100px 24px 60px; }
            nav { padding: 14px 20px; }
        }
    </style>
</head>
<body>

<div class="bg"></div>

<nav>
    <a href="/" class="nav-brand">Dapur Shamara</a>
    <ul class="nav-links">
        <li><a href="/contact">Contact</a></li>
        <li><a href="/admin/login">Login</a></li>
    </ul>
</nav>

<div class="contact-wrapper">
    <p class="contact-sub">Dapur Shamara Catering</p>
    <h1 class="contact-title">Contact Us</h1>
    <p class="contact-desc">Reach out to our dedicated team for any inquiries, assistance, or information you need.</p>

    <div class="contact-items">
        <div class="contact-item">
            <div class="contact-icon">
                <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg>
            </div>
            <span class="contact-text">dapur.shamara@gmail.com</span>
        </div>

        <div class="contact-item">
            <div class="contact-icon">
                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.07 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3 1.19h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <span class="contact-text">+62812 - 8751 - 275</span>
        </div>

        <div class="contact-item">
            <div class="contact-icon">
                <svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <span class="contact-text">Perumahan Curug Permai, Jl. Dirgantara Blok H1</span>
        </div>
    </div>
</div>

</body>
</html>
