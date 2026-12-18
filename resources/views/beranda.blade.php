<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Praktikum Blade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-pink { background-color: #ff2e88 !important; }
        .btn-pink { background-color: #e8232a; color: white; }
        .btn-pink:hover { background-color: #c81e24; color: white; }
    </style>
</head>
<body class="bg-pink">

    <!-- NAVBAR -->
    <nav class="bg-pink py-2">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="/beranda" class="text-white text-decoration-none fw-bold">
                🍓 Warung Mba Qirani
            </a>
            <div>
                <a href="/beranda" class="text-white text-decoration-none small me-2">Beranda</a>
                <a href="/menu" class="text-white text-decoration-none small me-2">Menu</a>
                <a href="/tentang" class="text-white text-decoration-none small me-2">Tentang</a>
                <a href="/pesan" class="text-white text-decoration-none small">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <div class="container mt-3">
        <div class="bg-white text-center p-5 rounded shadow-sm">
            <h1 class="fw-bold">Warung Digital mba qirani</h1>
            <p class="text-muted">Makanan rumahan, harga bersahabat.</p>
            <a href="/menu" class="btn btn-pink">Lihat Menu</a>
        </div>
    </div>

    <!-- MENU CARDS -->
    <div class="container mt-3">
        <div class="bg-white p-3 rounded shadow-sm">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="border p-3 rounded">
                        <h6 class="fw-bold mb-1">Nasi Goreng</h6>
                        <small class="text-muted">Menu andalan hari ini</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 rounded">
                        <h6 class="fw-bold mb-1">Mie Ayam</h6>
                        <small class="text-muted">Menu andalan hari ini</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 rounded">
                        <h6 class="fw-bold mb-1">Es Teh</h6>
                        <small class="text-muted">Menu andalan hari ini</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 rounded">
                        <h6 class="fw-bold mb-1">Soto Ayam</h6>
                        <small class="text-muted">Menu andalan hari ini</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 rounded">
                        <h6 class="fw-bold mb-1">Bakso</h6>
                        <small class="text-muted">Menu andalan hari ini</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 rounded">
                        <h6 class="fw-bold mb-1">Es Jeruk</h6>
                        <small class="text-muted">Menu andalan hari ini</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="container mt-3">
        <div class="bg-white p-2 rounded shadow-sm">
            <small>© 2026 Warung Digital mba qirani.</small>
        </div>
    </div>

</body>
</html>