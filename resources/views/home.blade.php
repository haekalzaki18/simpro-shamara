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
            --green: #4a8a55;
            --green-dark: #2d5a35;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --cream: #f0e6d0;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #080f09;
            background-image:
                radial-gradient(ellipse at 0% 0%, rgba(45,90,53,0.55) 0%, transparent 50%),
                radial-gradient(ellipse at 100% 100%, rgba(30,58,36,0.65) 0%, transparent 50%),
                radial-gradient(ellipse at 75% 8%, rgba(201,168,76,0.10) 0%, transparent 38%),
                radial-gradient(ellipse at 20% 90%, rgba(201,168,76,0.06) 0%, transparent 35%);
            color: #f0e6d0;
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
            background-image: repeating-linear-gradient(
                135deg, transparent, transparent 80px,
                rgba(255,255,255,0.01) 80px, rgba(255,255,255,0.01) 81px
            );
            pointer-events: none; z-index: 0;
        }

        nav, section { position: relative; z-index: 1; }

        .glow-tr {
            position: fixed; top: -150px; right: -150px;
            width: 550px; height: 550px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,0.09) 0%, transparent 65%);
            pointer-events: none; z-index: 0;
        }
        .glow-bl {
            position: fixed; bottom: -150px; left: -100px;
            width: 450px; height: 450px; border-radius: 50%;
            background: radial-gradient(circle, rgba(74,138,85,0.12) 0%, transparent 65%);
            pointer-events: none; z-index: 0;
        }

        /* NAVBAR */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 56px;
            background: rgba(8,15,9,0.90);
            border-bottom: 1px solid rgba(201,168,76,0.2);
            backdrop-filter: blur(16px);
        }

        nav::after {
            content: '';
            position: absolute; bottom: -1px; left: 56px; right: 56px;
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(201,168,76,0.5), transparent);
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 700;
            color: #f0e6d0; text-decoration: none;
            letter-spacing: 0.04em;
            display: flex; align-items: center; gap: 10px;
        }

        .nav-brand-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--gold); display: inline-block;
            box-shadow: 0 0 8px rgba(201,168,76,0.6);
        }

        .nav-links { display: flex; gap: 40px; list-style: none; align-items: center; }

        .nav-links a {
            font-size: 0.85rem; font-weight: 400;
            color: #c8b89a; text-decoration: none;
            letter-spacing: 0.15em; text-transform: uppercase;
            transition: color 0.2s; position: relative;
        }

        .nav-links a::after {
            content: ''; position: absolute;
            bottom: -4px; left: 0; width: 0; height: 1px;
            background: var(--gold); transition: width 0.3s;
        }
        .nav-links a:hover { color: var(--gold-light); }
        .nav-links a:hover::after { width: 100%; }

        .nav-links li:last-child a {
            border: 1px solid rgba(201,168,76,0.4);
            padding: 6px 20px;
            color: var(--gold-light);
            letter-spacing: 0.12em;
            transition: all 0.3s;
        }
        .nav-links li:last-child a:hover {
            background: rgba(201,168,76,0.1);
            border-color: var(--gold);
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
            font-weight: 900; color: var(--green);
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
            color: #b8a890; max-width: 500px;
            margin-bottom: 48px; font-weight: 300;
        }
        .hero-desc em { color: #8a7a5a; font-style: italic; }

        .hero-cta { display: flex; flex-direction: column; gap: 10px; }

        .hero-cta-label {
            font-size: 0.78rem; font-weight: 400;
            color: #6a5a3a; letter-spacing: 0.2em; text-transform: uppercase;
        }

        .btn-register {
            display: inline-block;
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--green); text-decoration: none;
            border-bottom: 2px solid rgba(74,138,85,0.5);
            padding-bottom: 6px;
            transition: all 0.3s; width: fit-content; position: relative;
        }
        .btn-register::after {
            content: '';
            position: absolute; bottom: -2px; left: 0;
            width: 0; height: 2px; background: var(--gold);
            transition: width 0.35s;
        }
        .btn-register:hover { color: var(--gold-light); }
        .btn-register:hover::after { width: 100%; }

        /* HERO IMAGE */
        .hero-image {
            display: flex; justify-content: center; align-items: center;
            animation: fadeInRight 1s ease both; position: relative;
        }

        .hero-image::before {
            content: '';
            position: absolute;
            width: 520px; height: 520px; border-radius: 50%;
            border: 1px solid rgba(201,168,76,0.12);
            animation: rotateSlow 20s linear infinite;
        }
        .hero-image::after {
            content: '';
            position: absolute;
            width: 560px; height: 560px; border-radius: 50%;
            border: 1px dashed rgba(74,138,85,0.15);
            animation: rotateSlow 30s linear infinite reverse;
        }

        .hero-image-frame {
            width: 460px; height: 460px;
            border-radius: 50%; overflow: hidden;
            border: 2px solid rgba(201,168,76,0.6);
            box-shadow:
            0 0 0 6px rgba(74,138,85,0.15),
            0 0 25px 6px rgba(201,168,76,0.35),
            0 0 60px 12px rgba(74,138,85,0.25),
            0 0 100px 20px rgba(201,168,76,0.12),
            0 25px 80px rgba(0,0,0,0.6),
            inset 0 0 60px rgba(0,0,0,0.2);
            position: relative; z-index: 2;
            animation: glowPulse 3s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% {
            box-shadow:
            0 0 0 6px rgba(74,138,85,0.15),
            0 0 25px 6px rgba(201,168,76,0.35),
            0 0 60px 12px rgba(74,138,85,0.25),
            0 0 100px 20px rgba(201,168,76,0.12),
            0 25px 80px rgba(0,0,0,0.6),
            inset 0 0 60px rgba(0,0,0,0.2);
            }
            50%   {
            box-shadow:
            0 0 0 6px rgba(74,138,85,0.25),
            0 0 35px 10px rgba(201,168,76,0.55),
            0 0 80px 20px rgba(74,138,85,0.35),
            0 0 130px 30px rgba(201,168,76,0.18),
            0 25px 80px rgba(0,0,0,0.6),
            inset 0 0 60px rgba(0,0,0,0.2);
            }
        }

        .hero-image-frame img {
            width: 100%; height: 100%;
            object-fit: cover; object-position: center; display: block;
        }

        /* ANIMATIONS */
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

        /* RESPONSIVE */
        @media (max-width: 900px) {
            nav { padding: 16px 24px; }
            nav::after { left: 24px; right: 24px; }
            .hero {
                grid-template-columns: 1fr;
                padding: 100px 24px 60px; text-align: center;
            }
            .hero-image { order: -1; }
            .hero-image::before { width: 320px; height: 320px; }
            .hero-image::after { width: 360px; height: 360px; }
            .hero-image-frame { width: 280px; height: 280px; }
            .btn-register { font-size: 1.3rem; }
            .hero-cta { align-items: center; }
            .hero-eyebrow { justify-content: center; }
            .hero-title-accent { justify-content: center; }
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

</body>
</html>