@props(['tipe' => 'success', 'pesan' => ''])

<div class="alert alert-{{ $tipe }} alert-dismissible fade show py-2 px-3 small mb-2" role="alert">
    {{ $pesan }}
    <button type="button" class="btn-close btn-close-small p-2" data-bs-dismiss="alert" aria-label="Close"></button>
</div>