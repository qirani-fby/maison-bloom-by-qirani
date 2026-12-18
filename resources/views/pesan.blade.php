@extends('layouts.app')
@section('title', 'Form Pesan')
@section('content')
<h1 class="mb-1 text-center">🌸 Form Pemesanan Bunga</h1>
<p class="text-muted text-center small mb-4">Silakan lengkapi data berikut untuk melakukan pemesanan bunga.</p>

{{-- INI KOTAK HIJAU KALO BERHASIL - Gambar 10 --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    ✅ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- INI KOTAK MERAH KALO ADA ERROR - Gambar 8 & 9 --}}
@if($errors->any())
<div class="alert alert-danger">
    <strong>Ada {{ $errors->count() }} kesalahan yang perlu diperbaiki.</strong>
    <p class="mb-1 mt-2">Periksa kembali data berikut:</p>
    <ul class="mb-0">
        @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('pesan.store') }}" class="card p-4">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan nama lengkap">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="contoh@email.com">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-control @error('telepon') is-invalid @enderror" placeholder="Contoh: 081234567890">
        @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3">
        <div class="col-md-8 mb-3">
            <label class="form-label">Pilih Bunga</label>
            <select name="menu" class="form-select @error('menu') is-invalid @enderror">
                <option value="">-- Pilih bunga --</option>
                @foreach(['Buket Mawar Merah','Buket Mawar Pink','Buket Matahari','Buket Lily Putih','Buket Snack','Buket Balon','Buket Skincare','Buket Uang','Buket Uang + Bunga','Bunga Meja','Standing Flower','Box Flower'] as $m)
                    <option value="{{ $m }}" @selected(old('menu', request('menu')) == $m)>{{ $m }}</option>
                @endforeach
            </select>
            @error('menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Jumlah Bunga</label>
            <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" class="form-control @error('jumlah') is-invalid @enderror">
            @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Metode Pembayaran</label>
        <div class="border rounded p-3">
            <div class="form-check"><input class="form-check-input" type="radio" name="metode" value="Tunai" @checked(old('metode') == 'Tunai')><label class="form-check-label">💵 Tunai</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="metode" value="Transfer" @checked(old('metode') == 'Transfer')><label class="form-check-label">🏦 Transfer</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="metode" value="QRIS" @checked(old('metode') == 'QRIS')><label class="form-check-label">📱 QRIS</label></div>
        </div>
        @error('metode')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3"><label class="form-label">Isi Kartu Ucapan</label><textarea name="ucapan" class="form-control" rows="3" placeholder="Contoh: Happy Graduation yaa...">{{ old('ucapan') }}</textarea></div>
    <div class="mb-3"><label class="form-label">Tanggal Kirim</label><input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control"></div>

    <button class="btn btn-gold w-100">Kirim Pesanan</button>
</form>
@endsection