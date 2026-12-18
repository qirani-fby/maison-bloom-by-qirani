<!DOCTYPE html>
<html>
<head><title>Warung Digital</title></head>
<body style="font-family:sans-serif; padding:30px">
    <h1>Daftar Menu Warung</h1>

    @foreach($produks as $p)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px; border-radius:8px">
            @if($loop->first)
                <span style="background:red; color:white; padding:2px 6px; border-radius:4px; font-size:12px;">TERLARIS</span>
            @endif

            @if($p['stok'] == 0)
                <s>{{ $p['nama'] }} - Rp {{ $p['harga'] }} - Stok Habis</s>
            @else
                <b>{{ $p['nama'] }}</b> - Rp {{ $p['harga'] }} - Stok: {{ $p['stok'] }}
            @endif
        </div>
    @endforeach

    <hr>
    <p><b>Total jumlah menu: {{ count($produks) }}</b></p>

    <a href="/tentang">Tentang</a> | <a href="/kontak">Kontak</a>
</body>
</html>