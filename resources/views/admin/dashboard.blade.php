<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>Dashboard Admin - Wisata Air Panas Wong Pulungan</title>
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
            background: #0d0805;
            min-height: 100vh;
            color: #f9fafb;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2.5rem;
            background: rgba(15, 23, 42, 0.98);
            border-bottom: 1px solid rgba(148, 163, 184, 0.3);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .top-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .top-logo {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.6);
        }

        .top-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .top-title {
            display: flex;
            flex-direction: column;
            font-size: 0.9rem;
        }

        .top-title strong {
            font-size: 1rem;
        }

        .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.5);
            font-size: 0.8rem;
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.75rem;
            color: #fff;
        }

        .logout-form {
            margin-left: 1rem;
        }

        .btn-logout {
            border-radius: 999px;
            border: 1px solid rgba(239, 68, 68, 0.7);
            background: rgba(127, 29, 29, 0.9);
            color: #fee2e2;
            padding: 0.55rem 1.1rem;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.03em;
            transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-logout:hover {
            background: rgba(185, 28, 28, 0.95);
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.6);
            transform: translateY(-1px);
        }

        .btn-logout:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.5);
        }

        .content {
            padding: 2.5rem 2.5rem 3rem;
            flex: 1;
        }

        .page-title {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: #9ca3af;
            margin-bottom: 2rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .card {
            border-radius: 18px;
            padding: 1.6rem 1.4rem;
            background: radial-gradient(circle at top left, rgba(249, 115, 22, 0.08), rgba(15, 23, 42, 0.98));
            border: 1px solid rgba(148, 163, 184, 0.4);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 150px;
        }

        .card-header {
            margin-bottom: 1.2rem;
        }

        .card-title {
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }

        .card-text {
            font-size: 0.85rem;
            color: #e5e7eb;
        }

        .card-footer {
            display: flex;
            justify-content: flex-end;
        }

        .btn-manage {
            border-radius: 999px;
            border: none;
            padding: 0.7rem 1.4rem;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.03em;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.55);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-manage span.icon {
            font-size: 1.05rem;
        }

        .btn-manage:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 32px rgba(249, 115, 22, 0.7);
            filter: brightness(1.05);
        }

        .btn-manage:active {
            transform: translateY(0);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.5);
        }

        .badge-soft {
            display: inline-flex;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.4);
            font-size: 0.75rem;
            color: #e5e7eb;
        }

        @media (max-width: 768px) {
            .top-bar {
                padding: 0.9rem 1.2rem;
            }

            .content {
                padding: 1.75rem 1.2rem 2.5rem;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
<header class="top-bar">
    <div class="top-left">
        {{-- <div class="top-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Wong Pulungan">
        </div> --}}
        <div class="top-title">
            <strong>Dashboard Admin</strong>
            <span>Wisata Air Panas Wong Pulungan</span>
        </div>
    </div>
    <div style="display: flex; align-items: center;">
        <div class="user-badge">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username, 0, 1)) }}
            </div>
            <div>
                <div style="font-weight: 500;">{{ auth()->user()->name ?? auth()->user()->username }}</div>
                <div style="font-size: 0.7rem; opacity: 0.8;">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </div>
</header>

<main class="content">
    <h1 class="page-title">Selamat datang, Admin</h1>
    <p class="page-subtitle">
        Kelola konten utama website: destinasi wisata, UMKM sekitar, dan galeri dokumentasi.
    </p>

    <div class="grid">
        {{-- <section class="card">
            <div class="card-header">
                <div class="badge-soft">Destinasi</div>
                <h2 class="card-title">Atur Destinasi</h2>
                <p class="card-text">
                    Tambahkan, ubah, atau nonaktifkan destinasi wisata yang tampil di halaman utama.
                </p>
            </div>
            <div class="card-footer">
                <a href="#" class="btn-manage">
                    <span>Kelola Destinasi</span>
                    <span class="icon">&rarr;</span>
                </a>
            </div>
        </section> --}}

        <section class="card">
            <div class="card-header">
                <div class="badge-soft">UMKM</div>
                <h2 class="card-title">Atur UMKM</h2>
                <p class="card-text">
                    Kelola data UMKM lokal yang mendukung ekosistem wisata sekitar Wong Pulungan.
                </p>
            </div>
            <div class="card-footer">
                <a href="{{ route('umkm.index') }}" class="btn-manage">
                    <span>Kelola UMKM</span>
                    <span class="icon">&rarr;</span>
                </a>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <div class="badge-soft">Galeri</div>
                <h2 class="card-title">Atur Galeri</h2>
                <p class="card-text">
                    Unggah dan susun foto-foto terbaik untuk ditampilkan di halaman galeri pengunjung.
                </p>
            </div>
            <div class="card-footer">
                <a href="{{ route('galeri.index') }}" class="btn-manage">
                    <span>Kelola Galeri</span>
                    <span class="icon">&rarr;</span>
                </a>
            </div>
        </section>
    </div>
</main>
</body>
</html>


