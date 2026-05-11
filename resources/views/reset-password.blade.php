<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Dapur Shamara</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --green: #0f670b; --green-dark: #0a4d07; }
        body { font-family: 'Lato', sans-serif; min-height: 100vh; }

        .bg {
            position: fixed;
            inset: 0;
            background: url('{{ asset("images/bg-catering.jpg") }}') center/cover no-repeat;
            background-color: #2d4a2a;
        }
        .bg::after { content: ''; position: absolute; inset: 0; background: rgba(0,0,0,0.45); }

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
            font-size: 1.3rem; font-weight: 700;
            color: #fff; text-decoration: none;
        }
        .nav-links { display: flex; gap: 40px; list-style: none; }
        .nav-links a { font-size: 1rem; font-weight: 700; color: #fff; text-decoration: none; }

        .wrapper {
            position: relative; z-index: 10;
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 100px 20px 60px;
            gap: 28px;
        }

        .logo-wrap img { width: 160px; filter: drop-shadow(0 4px 16px rgba(0,0,0,0.3)); }
        .logo-placeholder {
            width: 160px; height: 160px; border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.6);
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.1); backdrop-filter: blur(4px);
        }
        .logo-text { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: #fff; text-align: center; line-height: 1.3; }

        .card {
            width: 100%; max-width: 440px;
            display: flex; flex-direction: column; gap: 12px;
            animation: fadeUp 0.6s ease both;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--green); text-align: center; margin-bottom: 4px;
        }
        .card-desc { font-size: 0.9rem; color: rgba(255,255,255,0.8); text-align: center; line-height: 1.6; margin-bottom: 8px; }

        .form-input {
            width: 100%; padding: 16px 20px;
            border-radius: 50px; border: none;
            background: rgba(255,255,255,0.92);
            font-family: 'Lato', sans-serif; font-size: 1rem; color: #333;
            outline: none; transition: background 0.2s, box-shadow 0.2s;
        }
        .form-input::placeholder { color: #999; }
        .form-input:focus { background: #fff; box-shadow: 0 0 0 3px rgba(15,103,11,0.3); }

        .btn-submit {
            width: 100%; padding: 16px; border: none; border-radius: 50px;
            background: var(--green); color: #fff;
            font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 700;
            cursor: pointer; transition: background 0.2s; margin-top: 8px;
        }
        .btn-submit:hover { background: var(--green-dark); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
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

<div class="wrapper">
    <div class="logo-wrap">
        @if(file_exists(public_path('images/logo_shamara.png')))
            <img src="{{ asset('images/logo_shamara.png') }}" alt="Dapur Shamara">
        @else
            <div class="logo-placeholder">
                <div class="logo-text">DAPUR<br>SHAMARA</div>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card-title">Create New Password</div>
        <p class="card-desc">Your new password must be different from the previous password.</p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div style="display:flex;flex-direction:column;gap:14px;">
                <input type="email" name="email" class="form-input" placeholder="Email address" value="{{ $email ?? old('email') }}" required>
                <input type="password" name="password" class="form-input" placeholder="Enter new password" required>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Re enter new password" required>
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
