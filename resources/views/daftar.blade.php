<h1>Menu Hari Ini</h1>
<ul>
@forelse ($menu as $m)
    <li>
        {{ $loop->iteration }}. {{ $m['nama'] }} - Rp {{ $m['harga'] }}
        @if ($m['stok'] == 0)
            <strong>(HABIS)</strong> <s>stok 0</s>
        @endif
        @if ($loop->first)
            <span style="background:pink;color:pink;padding:2px 5px;">TERLARIS</span>
        @endif
    </li>
@empty
    <li>Belum ada menu</li>
@endforelse
</ul>
<p>Total Menu: {{ count($menu) }} menu</p>