@extends('layouts.app')
@section('title', 'Bunga Tidak Ditemukan')
@section('content')
<div class="text-center py-5">
    <h1 class="display-1">404 🌿</h1>
    <p class="lead">Yah, bunganya tidak ditemukan. Mungkin sudah layu atau salah alamat.</p>
    <a href="{{ route('menu.index') }}" class="btn btn-gold">Kembali ke Katalog</a>
</div>
@endsection