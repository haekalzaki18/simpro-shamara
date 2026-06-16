<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dapur Shamara</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green: #0f670b;
            --green-dark: #0a4d07;
            --cream: #faf8f3;
        }

        body {
            font-family: 'Lato', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* BACKGROUND */
        .bg {
            position: fixed;
            inset: 0;
            background: url('{{ asset("images/bg-catering.jpg") }}') center/cover no-repeat;
            /* Fallback gradient jika foto belum ada */
            background-color: #2d4a2a;
        }

        .bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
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
            letter-spacing: 0.04em;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: #a5d6a0; }

        /* LOGIN CARD */
        .login-wrapper {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px;
            gap: 28px;
        }

        .logo-wrap img {
            width: 180px;
            filter: drop-shadow(0 4px 16px rgba(0,0,0,0.3));
        }

        .logo-wrap-placeholder {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(4px);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            text-align: center;
            line-height: 1.3;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            animation: fadeUp 0.6s ease both;
        }

        .form-group { display: flex; flex-direction: column; }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            border-radius: 50px;
            border: none;
            background: rgba(255,255,255,0.92);
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            color: #333;
            outline: none;
            transition: background 0.2s, box-shadow 0.2s;
        }

        .form-input::placeholder { color: #999; }

        .form-input:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(15,103,11,0.3);
        }

        .forgot-link {
            text-align: right;
            margin-top: 6px;
            padding-right: 8px;
        }

        .forgot-link a {
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            opacity: 0.85;
            transition: opacity 0.2s;
        }

        .forgot-link a:hover { opacity: 1; }

        .btn-submit {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 50px;
            background: var(--green);
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-top: 8px;
            letter-spacing: 0.04em;
        }

        .btn-submit:hover { background: var(--green-dark); transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 600px) {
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
        <li><a href="/login">Login</a></li>
    </ul>
</nav>

<div class="login-wrapper">
    {{-- Logo --}}
    <div class="logo-wrap">
        @if(file_exists(public_path('images/logo_shamara.png')))
            <img src="{{ asset('images/logo_shamara.png') }}" alt="Dapur Shamara">
        @else
            <div class="logo-wrap-placeholder">
                <div class="logo-text">DAPUR<br>SHAMARA</div>
            </div>
        @endif
    </div>

    {{-- Form --}}
    <div class="login-card">
        @if(session('error'))
            <div style="background:rgba(220,38,38,0.85);color:#fff;padding:12px 20px;border-radius:12px;font-size:0.9rem;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="form-group">
                    <input type="text" name="email" class="form-input" placeholder="Username" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-input" placeholder="Password" required>
                    <div class="forgot-link">
                        <a href="{{ route('password.request') }}">Forgot Password</a>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
