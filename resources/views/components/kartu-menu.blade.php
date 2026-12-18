@props(['nama', 'harga', 'deskripsi', 'tersedia' => true, 'href' => '#', 'gambar' => ''])
<div class="card h-100 d-flex flex-column">
    <img src="{{ $gambar }}" alt="{{ $nama }}" class="card-img">
    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center">
            @if($tersedia)
                <span class="badge text-bg-success">Tersedia</span>
            @else
                <span class="badge text-bg-dark">Habis</span>
            @endif
            <span style="font-size:11px; color:#C9A24B; font-weight:700;">MAISON BLOOM</span>
        </div>
        <h5 class="mt-2">{{ $nama }}</h5>
        <p class="text-muted flex-grow-1" style="font-size:13px;">{{ $deskripsi }}</p>
        <p class="fw-bold mb-2">Rp {{ number_format($harga, 0, ',', '.') }}</p>
        @if($tersedia)
            <a href="{{ $href }}" class="btn btn-dark w-100">◎ Lihat Detail</a>
        @else
            <button class="btn btn-secondary w-100" disabled>Habis / Pre-Order</button>
        @endif
    </div>
</div>