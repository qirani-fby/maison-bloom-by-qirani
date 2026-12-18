@extends('layouts.app')
@section('title', $menu['nama'])
@section('content')
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
    <li class="breadcrumb-item"><a href="{{ route('menu.index') }}">Katalog</a></li>
    <li class="breadcrumb-item active">{{ $menu['nama'] }}</li>
</ol></nav>
<div class="row g-4">
    <div class="col-md-5"><img src="{{ $menu['gambar'] }}" class="w-100 rounded-4" style="height:380px; object-fit:cover;" alt="{{ $menu['nama'] }}"></div>
    <div class="col-md-7">
        <span class="badge text-bg-dark mb-2">{{ $menu['kategori'] }}</span>
        <h1 class="h2">{{ $menu['nama'] }}</h1>
        <p class="fs-4 fw-semibold">Rp {{ number_format($menu['harga'], 0, ',', '.') }}</p>
        <p>{{ $menu['deskripsi'] }}</p>
        @if($menu['tersedia'])
            <a href="{{ route('pesan.create', ['menu' => $menu['nama']]) }}" class="btn btn-gold">Pesan Sekarang</a>
        @else
            <button class="btn btn-secondary" disabled>Sedang Habis</button>
        @endif
    </div>
</div>
@endsection