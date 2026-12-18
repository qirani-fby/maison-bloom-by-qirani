<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Maison Bloom by Qirani')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        <p class="fw-semibold mb-3" style="word-break:break-word; white-space:normal;">Selamat Datang di Maison Bloom by Qirani</p>
}
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap');
        body{font-family:'Inter',sans-serif;background:#FAF7F2;color:#2B2B2B}
        h1,h2,h3{font-family:'Cormorant Garamond',serif;color:#1A2E22}
        .navbar{background:#1A2E22 !important}
        .navbar-brand{font-family:'Cormorant Garamond',serif;font-weight:700;letter-spacing:1px;color:#F5EEDD !important;font-size:21px}
        .navbar-brand span{color:#C9A24B}
        .nav-link{color:#EDE6D6 !important;font-size:13px;font-weight:500}
        .nav-link.active,.nav-link:hover{color:#1A2E22 !important;background:#C9A24B;border-radius:999px}
        .btn-gold{background:#C9A24B;color:#fff;border:none}.btn-gold:hover{background:#B08D3A;color:#fff}
        .btn-dark{background:#1A2E22;border:none}
        .card{border:1px solid #EDE6D6;border-radius:20px;box-shadow:0 10px 30px rgba(26,46,34,.08);overflow:hidden}
        .card h5{font-family:'Cormorant Garamond',serif;font-size:21px}
        .card-img{height:210px;object-fit:cover;width:100%}
        footer{background:#1A2E22;color:#D8CFC0;text-align:center;padding:28px 16px;font-size:12px}
        footer b{font-family:'Cormorant Garamond',serif;font-size:18px;color:#F5EEDD;letter-spacing:1px}
        .eyebrow{font-size:11px;letter-spacing:3px;color:#C9A24B;font-weight:700}
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top"><div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">MAISON BLOOM <span>by Qirani</span></a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Katalog</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pesan.*') ? 'active' : '' }}" href="{{ route('pesan.create') }}">Pesan</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
    </ul></div>
</div></nav>
<main class="container py-4">@yield('content')</main>
<footer><b>MAISON BLOOM by Qirani</b><br>Atelier Bunga — Rangkasbitung • Est. 2026<br><small>Say it with flowers, say it beautifully.</small></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>