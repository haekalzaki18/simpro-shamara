<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Dapur Shamara</title>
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
            overflow-x: hidden;
        }

        .bg {
            position: fixed;
            inset: 0;
            background: url('{{ asset("images/bg-catering.jpg") }}') center/cover no-repeat;
            background-color: #2d4a2a;
        }

        .bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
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

        .register-wrapper {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 60px;
            gap: 28px;
        }

        .logo-wrap img {
            width: 160px;
            filter: drop-shadow(0 4px 16px rgba(0,0,0,0.3));
        }

        .logo-wrap-placeholder {
            width: 160px;
            height: 160px;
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
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            text-align: center;
            line-height: 1.3;
        }

        .register-card {
            width: 100%;
            max-width: 960px;
            animation: fadeUp 0.6s ease both;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px 32px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--green);
            letter-spacing: 0.02em;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 14px 20px;
            border-radius: 50px;
            border: none;
            background: rgba(255,255,255,0.92);
            font-family: 'Lato', sans-serif;
            font-size: 0.95rem;
            color: #333;
            outline: none;
            transition: background 0.2s, box-shadow 0.2s;
            appearance: none;
            -webkit-appearance: none;
        }

        .form-input::placeholder { color: #999; }
        .form-input:focus, .form-select:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(15,103,11,0.3);
        }

        .select-wrap {
            position: relative;
        }

        .select-wrap::after {
            content: '▼';
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.7rem;
            color: #666;
            pointer-events: none;
        }

        .form-select { padding-right: 40px; cursor: pointer; }

        .btn-wrap {
            display: flex;
            justify-content: center;
            margin-top: 32px;
        }

        .btn-submit {
            padding: 16px 80px;
            border: none;
            border-radius: 50px;
            background: var(--green);
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            letter-spacing: 0.04em;
        }

        .btn-submit:hover { background: var(--green-dark); transform: translateY(-1px); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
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

<div class="register-wrapper">
    <div class="logo-wrap">
        @if(file_exists(public_path('images/logo_shamara.png')))
            <img src="{{ asset('images/logo_shamara.png') }}" alt="Dapur Shamara">
        @else
            <div class="logo-wrap-placeholder">
                <div class="logo-text">DAPUR<br>SHAMARA</div>
            </div>
        @endif
    </div>

    <div class="register-card">
        @if($errors->any())
            <div style="background:rgba(220,38,38,0.85);color:#fff;padding:12px 20px;border-radius:12px;font-size:0.9rem;margin-bottom:16px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-input" placeholder="Input text here" value="{{ old('first_name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-input" placeholder="Input text here" value="{{ old('last_name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <div class="select-wrap">
                        <select name="role" class="form-select" required>
                            <option value="" disabled selected>Pilih Role</option>
                            <option value="marketing" {{ old('role') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="finance" {{ old('role') == 'finance' ? 'selected' : '' }}>Finance</option>
                            <option value="gudang" {{ old('role') == 'gudang' ? 'selected' : '' }}>Gudang</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input" placeholder="Input text here" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-input" placeholder="Input text here" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Input text here" required>
                </div>
            </div>

            <div class="btn-wrap">
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
