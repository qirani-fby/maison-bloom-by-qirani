@extends('layouts.app')
@section('title', 'Kontak')
@section('content')

<div class="bg-white p-4 rounded shadow-sm">
    <h3 class="fw-bold">Hubungi Kami ❤️</h3>

    <x-notifikasi tipe="warning" pesan="Pesan kamu akan dibalas maksimal 1x24 jam." />

    <form>
        <div class="mb-3">
            <label class="form-label fw-bold small">Nama</label>
            <input type="text" class="form-control" placeholder="Nama lengkap">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold small">Pesan</label>
            <textarea class="form-control" rows="3" placeholder="Tulis pesanmu..."></textarea>
        </div>
        <button type="submit" class="btn btn-pink">Kirim</button>
    </form>

    <p class="small text-muted mt-3 mb-0">
        Dengan mengirim pesan, kamu menyetujui 
        <a href="#" data-bs-toggle="modal" data-bs-target="#syaratModal">Syarat dan Ketentuan</a> kami.
    </p>
</div>

{{-- MODAL - WARNA UDAH DISAMAIN JUGA --}}
<div class="modal fade" id="syaratModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-pink text-white">
                <h5 class="modal-title fw-bold">Syarat dan Ketentuan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ol class="small mb-0 ps-3">
                    <li>Pesanan diproses setelah pembayaran dikonfirmasi.</li>
                    <li>Gratis ongkir untuk jarak sampai 3 km.</li>
                    <li>Pesanan yang sudah dimasak tidak dapat dibatalkan.</li>
                    <li>Jam operasional 08.00 - 21.00 WIB.</li>
                    <li>Data kontak hanya dipakai untuk keperluan pesanan.</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-pink btn-sm" data-bs-dismiss="modal">Saya Setuju</button>
            </div>
        </div>
    </div>
</div>

@endsection