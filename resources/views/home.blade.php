@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<p class="fw-semibold mb-3" style="word-break:break-word;">Halo Sahabat Maison Bloom by Qirani</p>
<div class="text-center text-white rounded-4 p-5" style="background:linear-gradient(180deg,#1A2E22 0%,#2A4433 55%,#C9A24B 100%);">
    <div style="font-size:36px;">🌿</div>
    <p class="eyebrow mt-2" style="color:#E8D9B0;">ATELIER BUNGA • RANGKASBITUNG</p>
    <h1 class="display-5 text-white">Maison Bloom<br>by Qirani</h1>
    <p class="small text-white-50">Jam Operasional Setiap hari, 08.00 - 14.00 WIB</p>
    <p class="small mx-auto" style="max-width:560px;"> Dapatkan rangkaian bunga premium yang dirangkai tangan oleh florist kami — mawar impor, lily segar, dan buket eksklusif untuk momen yang tak terlupakan.</p>
    <a href="{{ route('menu.index') }}" class="btn btn-gold mt-2">✦ produk kami </a>
</div>

<div class="mt-4">
    <p class="fw-bold mb-1">✦ Best Seller di Toko Kami</p>
    <p class="text-muted small mb-3">Pilihan rangkaian bunga paling laris, paling sering dipesan untuk wisuda, anniversary, dan hadiah istimewa.</p>
    <div class="row g-4">
        @foreach($best->take(3) as $m)
        <div class="col-md-4"><x-kartu-menu :nama="$m['nama']" :harga="$m['harga']" :deskripsi="$m['deskripsi']" :tersedia="$m['tersedia']" :gambar="$m['gambar']" :href="route('menu.show', $m['id'])" /></div>
        @endforeach
    </div>
</div>

<div class="text-center rounded-4 p-4 mt-4" style="background:linear-gradient(180deg,#F5EEDD,#EDE6D6); border:1px solid #EDE6D6;">
    <p style="font-family:'Cormorant Garamond',serif; font-size:22px; font-weight:700;">Dapatkan Bunga Kesukaan Anda!</p>
    <a href="{{ route('menu.index') }}" class="btn btn-dark btn-sm mt-2">✦ Lihat Katalog</a>
</div>

<div class="text-center mt-3"><a href="{{ route('kontak') }}" class="btn btn-gold btn-sm">ⓘ Informasi Pemesanan</a></div>

<div class="row g-3 mt-4 text-center">
    <div class="col-md-4"><div class="card p-4"><div style="font-size:28px;">🌹</div><b>Mawar Impor Premium</b><p class="text-muted small mb-0">Kelopak tebal, wangi, diimpor langsung.</p></div></div>
    <div class="col-md-4"><div class="card p-4"><div style="font-size:28px;">✉️</div><b>Kartu Ucapan Tulis Tangan</b><p class="text-muted small mb-0">Ditulis kaligrafi, bukan print biasa.</p></div></div>
    <div class="col-md-4"><div class="card p-4"><div style="font-size:28px;">🛵</div><b>White-Glove Delivery</b><p class="text-muted small mb-0">Box khusus, bunga sampai tetap tegak.</p></div></div>
</div>
@endsection