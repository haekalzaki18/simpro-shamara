<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Shamara Catering</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green: #0f670b;
            --green-dark: #0a4d07;
            --green-light: #e8f5e2;
            --cream: #faf8f3;
            --black: #111;
            --gray: #6b7280;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: var(--cream);
            color: var(--black);
            overflow-x: hidden;
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 48px;
            background: rgba(250,248,243,0.95);
            border-bottom: 2px solid var(--green);
            backdrop-filter: blur(8px);
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--black);
            text-decoration: none;
            letter-spacing: 0.02em;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--black);
            text-decoration: none;
            letter-spacing: 0.04em;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--green); }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 120px 80px 80px;
            gap: 60px;
        }

        .hero-content { animation: fadeInLeft 0.9s ease both; }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 6vw, 5.5rem);
            font-weight: 900;
            color: var(--green);
            line-height: 1.05;
            margin-bottom: 32px;
        }

        .hero-desc {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #444;
            max-width: 520px;
            margin-bottom: 48px;
        }

        .hero-cta {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .hero-cta-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--gray);
            letter-spacing: 0.06em;
        }

        .btn-register {
            display: inline-block;
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--green);
            text-decoration: none;
            border-bottom: 3px solid var(--green);
            padding-bottom: 4px;
            transition: all 0.2s;
            width: fit-content;
        }

        .btn-register:hover {
            color: var(--green-dark);
            border-color: var(--green-dark);
            padding-left: 8px;
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeInRight 0.9s ease both;
        }   

        .hero-image-frame {
            width: 480px;
            height: 480px;
            border-radius: 50%;
            overflow: hidden;
            border: 6px solid var(--green);
            box-shadow: 0 20px 60px rgba(15,103,11,0.2);
            position: relative;
        }

        .hero-image-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        
        }

        .hero-image-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #c8e6c4, #a5d6a0);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--green-dark);
            font-size: 1rem;
            font-weight: 700;
        }

        .hero-image-placeholder svg {
            width: 80px;
            height: 80px;
            opacity: 0.5;
        }

        /* ANIMATIONS */
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            nav { padding: 16px 24px; }
            .hero {
                grid-template-columns: 1fr;
                padding: 100px 24px 60px;
                text-align: center;
            }
            .hero-image { order: -1; }
            .hero-image-frame { width: 280px; height: 280px; }
            .btn-register { font-size: 1.3rem; }
            .hero-cta { align-items: center; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">Dapur Shamara</a>
    <ul class="nav-links">
        <li><a href="/contact">Contact</a></li>
        <li><a href="/admin/login">Login</a></li>
    </ul>
</nav>

<section class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Dapur Shamara<br>Catering</h1>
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
            {{-- Ganti src dengan foto catering kamu --}}
            <img src="{{ asset('images/hero-catering.jpg') }}" alt="Dapur Shamara Catering">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/>
                    <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                    <line x1="9" y1="9" x2="9.01" y2="9"/>
                    <line x1="15" y1="9" x2="15.01" y2="9"/>
                </svg>
                <span>Foto Catering</span>
                <small>Ganti dengan gambar asli</small>
            </div>
        </div>
    </div>
</section>

</body>
</html>
