<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bloom by Qirani')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fff5f8; color: #333; line-height: 1.6; }
        a { text-decoration: none; }

        /* NAVBAR */
        .navbar { background: #f8a4c0; padding: 14px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 10; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: white; font-weight: 800; font-size: 20px; }
        .nav-links { display: flex; gap: 20px; list-style: none; }
        .nav-links a { color: white; font-weight: 600; padding: 6px 12px; border-radius: 20px; }
        .nav-links a.active, .nav-links a:hover { background: rgba(255,255,255,0.25); }

        /* LAYOUT */
        .container { max-width: 1100px; margin: 0 auto; padding: 0 16px; }
        main { min-height: 70vh; padding: 24px 16px 50px; }
        footer { text-align: center; color: #999; padding: 20px; border-top: 1px solid #eee; background: white; font-size: 13px; }

        /* JUDUL & TEKS */
        h1 { font-size: 30px; margin-bottom: 8px; }
        .text-muted { color: #888; }
        .lead { font-size: 18px; color: #666; }

        /* GRID - pengganti Bootstrap row/col */
        .row { display: flex; flex-wrap: wrap; gap: 16px; }
        .col-md-3 { flex: 1 1 220px; max-width: 25%; }
        .col-md-5 { flex: 1 1 300px; max-width: 40%; }
        .col-md-7 { flex: 1 1 400px; max-width: 58%; }
        .col-sm-6 { flex: 1 1 220px; }
        @media (max-width: 768px) {
            .col-md-3, .col-md-5, .col-md-7 { max-width: 100%; }
            .nav-links { gap: 8px; font-size: 13px; }
            .navbar-brand { font-size: 16px; }
        }

        /* CARD */
        .card { background: white; border-radius: 16px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); height: 100%; display: flex; flex-direction: column; }
        .card h5 { font-size: 18px; margin-bottom: 6px; }
        .card p { font-size: 14px; }
        .flex-grow-1 { flex-grow: 1; }

        /* BUTTON */
        .btn { display: inline-block; padding: 10px 18px; border-radius: 999px; border: none; cursor: pointer; font-weight: 700; font-size: 14px; text-align: center; }
        .btn-pink { background: #f8a4c0; color: white; }
        .btn-pink:hover { background: #f07ba6; }
        .btn-dark { background: #333; color: white; }
        .btn-outline-dark { background: white; color: #333; border: 1.5px solid #333; }
        .btn-secondary { background: #ccc; color: white; cursor: not-allowed; }
        .btn-outline-danger { background: white; color: #d63384; border: 1.5px solid #d63384; }
        .btn-sm { padding: 6px 14px; font-size: 13px; }

        /* BADGE & LAINNYA */
        .badge { display: inline-block; background: #333; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; margin-bottom: 10px; }
        .bg-light { background: white; border-radius: 20px; padding: 40px 20px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .bg-secondary-subtle { background: #ffe6ef; border-radius: 16px; padding: 60px 20px; text-align: center; color: #d63384; font-weight: 600; }
        .fs-4 { font-size: 22px; }
        .fw-semibold, .fw-bold { font-weight: 700; }
        .mb-1 { margin-bottom: 4px; } .mb-2 { margin-bottom: 8px; } .mb-3 { margin-bottom: 14px; } .mb-4 { margin-bottom: 20px; }
        .g-3, .g-4 { gap: 16px; }
        .d-flex { display: flex; } .gap-2 { gap: 8px; } .flex-wrap { flex-wrap: wrap; }
        .text-center { text-align: center; } .py-5 { padding: 50px 0; } .display-1 { font-size: 70px; }

        /* FORM */
        .form-control, .form-select { width: 100%; padding: 11px 14px; border: 1.5px solid #ddd; border-radius: 12px; font-size: 14px; background: white; outline: none; }
        .form-control:focus, .form-select:focus { border-color: #f8a4c0; }
        .form-label { font-weight: 600; display: block; margin-bottom: 6px; font-size: 14px; }
        textarea.form-control { resize: vertical; }

        /* BREADCRUMB */
        .breadcrumb { display: flex; gap: 8px; list-style: none; font-size: 14px; margin-bottom: 20px; }
        .breadcrumb a { color: #d63384; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🌸 Bloom by Qirani</a>
        <ul class="nav-links">
            <li><a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
            <li><a class="{{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Katalog</a></li>
            <li><a class="{{ request()->routeIs('pesan.*') ? 'active' : '' }}" href="{{ route('pesan.create') }}">Pesan</a></li>
            <li><a class="{{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
        </ul>
    </div>
</nav>
<main class="container">@yield('content')</main>
<footer><small>&copy; 2026 Bloom by Qirani - Say it with flowers</small></footer>
</body>
</html>