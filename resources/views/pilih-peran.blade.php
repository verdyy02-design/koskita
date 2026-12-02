<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Peran - {{ config('koskita.nama') }}</title>
    <style>
        :root { --biru:#2563eb; --biru-tua:#1e3a8a; --abu:#64748b; --garis:#e2e8f0; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; background:linear-gradient(135deg,#eff6ff,#f1f5f9); min-height:100vh; color:#0f172a; }
        .logo { display:block; padding:22px 28px; font-size:1.4rem; font-weight:800; color:var(--biru-tua); text-decoration:none; }
        .isi { max-width:980px; margin:0 auto; padding:20px; text-align:center; }
        h1 { font-size:clamp(1.5rem,4vw,2.1rem); color:var(--biru-tua); margin-top:20px; }
        .sub { color:var(--abu); margin:8px 0 34px; }
        .pilihan { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:20px; }
        .kartu { background:#fff; border-radius:18px; padding:30px 22px; box-shadow:0 6px 20px rgba(15,23,42,.08); text-decoration:none; color:inherit; border:2px solid transparent; transition:.15s; }
        .kartu:hover { border-color:var(--biru); transform:translateY(-3px); }
        .ikon { width:78px; height:78px; border-radius:50%; background:#dbeafe; color:var(--biru); display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:800; margin:0 auto 16px; }
        .kartu b { display:block; font-size:1.2rem; margin-bottom:6px; }
        .kartu span { color:var(--abu); font-size:.95rem; }
        .kembali { display:inline-block; margin-top:34px; padding:12px 40px; border-radius:12px; background:#1e293b; color:#fff; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <a class="logo" href="{{ route('home') }}">{{ config('koskita.nama') }}</a>
    <div class="isi">
        <h1>Sebelum login, pilih peran Anda.</h1>
        <p class="sub">Setiap peran memiliki halaman login sendiri.</p>

        <div class="pilihan">
            <a class="kartu" href="{{ route('login.role', 'penghuni') }}">
                <div class="ikon">P</div>
                <b>Penghuni</b>
                <span>Lihat tagihan, bayar, dan laporkan keluhan kamar.</span>
            </a>
            <a class="kartu" href="{{ route('login.role', 'admin') }}">
                <div class="ikon">A</div>
                <b>Admin</b>
                <span>Kelola kamar, penghuni, pembayaran, dan laporan.</span>
            </a>
            <a class="kartu" href="{{ route('login.role', 'teknisi') }}">
                <div class="ikon">T</div>
                <b>Teknisi</b>
                <span>Lihat tugas perbaikan dan perbarui progresnya.</span>
            </a>
        </div>

        <a class="kembali" href="{{ route('home') }}">Kembali</a>
    </div>
</body>
</html>