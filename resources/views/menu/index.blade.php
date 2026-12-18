@extends('layouts.app')
@section('title', 'Katalog Bunga')
@section('content')
<h1>Katalog Bunga</h1>
<p class="text-muted mb-3">Bunga segar setiap hari, bisa request warna & kartu ucapan.</p>
<div class="mb-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('menu.index') }}" class="btn btn-sm {{ !$kategori ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
    @foreach($daftarKategori as $k)
        <a href="{{ route('menu.index', ['kategori' => $k]) }}" class="btn btn-sm {{ $kategori == $k ? 'btn-dark' : 'btn-outline-dark' }}">{{ $k }}</a>
    @endforeach
</div>
<div class="row g-4">
    @forelse($daftarMenu as $m)
    <div class="col-md-4"><x-kartu-menu :nama="$m['nama']" :harga="$m['harga']" :deskripsi="$m['deskripsi']" :tersedia="$m['tersedia']" :gambar="$m['gambar']" :href="route('menu.show', $m['id'])" /></div>
    @empty
    <p class="text-muted">Kategori ini belum ada bunganya.</p>
    @endforelse
</div>
@endsection