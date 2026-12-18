@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<h1>Kontak Kami</h1>
<p class="text-muted">Kami siap membantu pesananmu.</p>
<p><b>Alamat:</b> Maison Bloom by Qirani, Rangkasbitung<br><b>IG:</b> @maisonbloom.qirani<br><b>WA:</b> 0800-3400-7800<br><b>Email:</b> halo@maisonbloom.id<br><b>Jam Buka:</b> Setiap hari, 08.00 - 14.00 WIB</p>
<a href="{{ route('pesan.create') }}" class="btn btn-gold">Pesan Sekarang</a>
@endsection