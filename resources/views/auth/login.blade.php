<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>Login Admin - Wisata Air Panas Wong Pulungan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top, #3b2616 0, #0d0805 45%, #050304 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 1.75rem;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(22, 12, 8, 0.9));
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow:
                0 24px 80px rgba(0, 0, 0, 0.65),
                0 0 0 1px rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(20px);
        }

        .login-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .login-logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }

        .login-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .login-title {
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .login-subtitle {
            font-size: 0.9rem;
            color: #d1d5db;
            max-width: 280px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        label {
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.3rem;
            display: block;
        }

        .field-group {
            display: flex;
            flex-direction: column;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 0.9rem;
            border-radius: 12px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(15, 23, 42, 0.85);
            color: #f9fafb;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: #9ca3af;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 1px rgba(249, 115, 22, 0.7), 0 12px 30px rgba(249, 115, 22, 0.35);
            background: rgba(15, 23, 42, 0.98);
        }

        .error-text {
            margin-top: 0.35rem;
            font-size: 0.78rem;
            color: #fecaca;
        }

        .alert-error {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            background: rgba(127, 29, 29, 0.85);
            border: 1px solid rgba(254, 202, 202, 0.6);
            color: #fee2e2;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            display: flex;
            gap: 0.5rem;
            align-items: flex-start;
        }

        .alert-badge {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            border: 1px solid rgba(254, 202, 202, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .login-footer {
            margin-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .btn-submit {
            margin-top: 0.5rem;
            width: 100%;
            padding: 0.9rem 1rem;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            letter-spacing: 0.03em;
            box-shadow: 0 14px 40px rgba(249, 115, 22, 0.5);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 45px rgba(249, 115, 22, 0.65);
            filter: brightness(1.03);
        }

        .btn-submit:active {
            transform: translateY(0);
            box-shadow: 0 8px 25px rgba(249, 115, 22, 0.45);
        }

        .back-link {
            color: #e5e7eb;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .back-link span {
            font-size: 1.1rem;
        }

        .back-link:hover {
            color: #f97316;
            transform: translateX(-1px);
        }

        @media (max-width: 600px) {
            body {
                padding: 1.5rem 1rem;
                align-items: flex-start;
            }

            .login-wrapper {
                margin-top: 2.5rem;
                padding: 2rem 1.4rem;
            }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-header">
        <div class="login-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Wong Pulungan">
        </div>
        <h1 class="login-title">Login Admin</h1>
        <p class="login-subtitle">
            Masuk ke panel pengelolaan untuk mengatur destinasi, UMKM, dan galeri Wisata Air Panas Wong Pulungan.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <div class="alert-badge">!</div>
            <div>
                <strong>Gagal masuk.</strong>
                <div>Periksa kembali username dan password Anda.</div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.process') }}">
        @csrf

        <div class="field-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username admin"
                autocomplete="username"
            >
            @error('username')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
            >
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-submit">
            Masuk ke Dashboard
        </button>
    </form>

    <div class="login-footer">
        <a href="{{ url('/') }}" class="back-link">
            <span>&larr;</span>
            <span>Kembali ke halaman utama</span>
        </a>
        <span>Admin area &middot; {{ date('Y') }}</span>
    </div>
</div>
</body>
</html>


