<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilih Peran - {{ config('koskita.nama') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap"></noscript>

    <style>
        :root {
            --accent: #2563eb;
            --accent-soft: #8fb0ff;
            --bg-top: #0b1230;
            --bg-bottom: #05070f;
            --field: #0f1426;
            --field-line: rgba(255, 255, 255, .08);
            --text: #f1f5ff;
            --muted: #8b95b0;
        }

        * { box-sizing: border-box; }

        html, body { height: 100%; margin: 0; }

        body {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 32px 20px;
            overflow-x: hidden;
            font-family: 'Figtree', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--text);
            background:
                radial-gradient(900px 520px at 50% -8%, rgba(37, 99, 235, .55), transparent 70%),
                linear-gradient(180deg, var(--bg-top), var(--bg-bottom) 70%);
            background-color: var(--bg-bottom);
        }

        .rings { position: fixed; top: -260px; left: 50%; width: 0; height: 0; pointer-events: none; }
        .rings span { position: absolute; top: 50%; left: 50%; border: 1px solid rgba(255, 255, 255, .06); border-radius: 50%; transform: translate(-50%, -50%); }
        .rings span:nth-child(1) { width: 560px; height: 560px; }
        .rings span:nth-child(2) { width: 820px; height: 820px; }
        .rings span:nth-child(3) { width: 1080px; height: 1080px; }

        .wrap { position: relative; width: 100%; max-width: 900px; }

        .brand {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-bottom: 28px; color: var(--accent-soft);
            font-size: 1.7rem; font-weight: 700; letter-spacing: -0.02em; text-decoration: none;
        }
        .brand svg { width: 34px; height: 34px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }

        .heading { margin-bottom: 34px; text-align: center; }
        .heading h1 { margin: 0 0 8px; font-size: 1.6rem; font-weight: 600; letter-spacing: -0.01em; }
        .heading p { margin: 0 auto; max-width: 360px; color: var(--muted); font-size: .9rem; line-height: 1.55; }

        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }

        .card {
            display: block; padding: 30px 22px; text-align: center; text-decoration: none; color: inherit;
            background: var(--field); border: 1px solid var(--field-line); border-radius: 24px;
            transition: border-color .15s, transform .15s, box-shadow .15s;
        }
        .card:hover {
            border-color: var(--accent); transform: translateY(-3px);
            box-shadow: 0 12px 34px rgba(37, 99, 235, .25);
        }
        .card:focus-visible { outline: 3px solid rgba(143, 176, 255, .6); outline-offset: 2px; }

        .icon {
            display: grid; place-items: center; width: 74px; height: 74px; margin: 0 auto 18px;
            border-radius: 50%; background: rgba(37, 99, 235, .18); color: var(--accent-soft);
        }
        .icon svg { width: 34px; height: 34px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }

        .card b { display: block; margin-bottom: 8px; font-size: 1.15rem; font-weight: 600; }
        .card span { color: var(--muted); font-size: .88rem; line-height: 1.55; }

        .back {
            display: block; width: 100%; max-width: 420px; height: 54px; margin: 32px auto 0;
            line-height: 54px; text-align: center; text-decoration: none;
            background: var(--field); border: 1px solid var(--field-line); border-radius: 999px;
            color: var(--text); font-weight: 600; transition: border-color .15s, background-color .15s;
        }
        .back:hover { border-color: var(--accent); }
        .back:focus-visible { outline: 3px solid rgba(143, 176, 255, .6); outline-offset: 2px; }

        .footer { margin-top: 36px; color: #5d6786; font-size: .82rem; text-align: center; }

        @media (max-width: 480px) {
            body { padding: 24px 18px; align-items: start; }
            .heading h1 { font-size: 1.4rem; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>

<body>

    <div class="rings" aria-hidden="true">
        <span></span><span></span><span></span>
    </div>

    <main class="wrap">

        <a class="brand" href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
            {{ config('koskita.nama') }}
        </a>

        <div class="heading">
            <h1>Sebelum login, pilih peran Anda.</h1>
            <p>Setiap peran memiliki halaman login sendiri.</p>
        </div>

        <div class="cards">
            <a class="card" href="{{ route('login.role', 'penghuni') }}">
                <div class="icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                </div>
                <b>Penghuni</b>
                <span>Lihat tagihan, bayar, dan laporkan keluhan kamar.</span>
            </a>

            <a class="card" href="{{ route('login.role', 'admin') }}">
                <div class="icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
                </div>
                <b>Admin</b>
                <span>Kelola kamar, penghuni, pembayaran, dan laporan.</span>
            </a>

            <a class="card" href="{{ route('login.role', 'teknisi') }}">
                <div class="icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
                <b>Teknisi</b>
                <span>Lihat tugas perbaikan dan perbarui progresnya.</span>
            </a>
        </div>

        <a class="back" href="{{ route('home') }}">Kembali</a>

        <div class="footer">
            {{ config('koskita.nama') }} &middot; Sistem Manajemen Kos
        </div>

    </main>

</body>
</html>