<?php

namespace App\Http\Controllers;

class MenuController 
{
    private function dataMenu(): array
    {
        return [
            ['id' => 1, 'nama' => 'Buket Mawar Merah', 'harga' => 85000, 'kategori' => 'Buket Bunga', 'tersedia' => true, 'deskripsi' => '12 tangkai mawar merah segar, wrapping premium + kartu ucapan gratis.', 'gambar' => 'https://images.unsplash.com/photo-1518895949257-7621c3c786d7?w=600&q=80', 'best' => true],
            ['id' => 2, 'nama' => 'Buket Mawar Pink', 'harga' => 90000, 'kategori' => 'Buket Bunga', 'tersedia' => true, 'deskripsi' => '15 tangkai mawar pink soft, wrapping pastel, manis banget.', 'gambar' => 'https://images.unsplash.com/photo-1494972308805-463bc619d34e?w=600&q=80', 'best' => false],
            ['id' => 3, 'nama' => 'Buket Matahari', 'harga' => 95000, 'kategori' => 'Buket Bunga', 'tersedia' => true, 'deskripsi' => 'Bunga matahari cerah, bikin mood langsung naik.', 'gambar' => 'https://images.unsplash.com/photo-1470509037663-253afd7f0f51?w=600&q=80', 'best' => true],
            ['id' => 4, 'nama' => 'Buket Lily Putih', 'harga' => 110000, 'kategori' => 'Buket Bunga', 'tersedia' => true, 'deskripsi' => 'Lily putih elegan, wangi lembut.', 'gambar' => 'https://images.unsplash.com/photo-1508610048659-a06b669e3321?w=600&q=80', 'best' => false],
            ['id' => 5, 'nama' => 'Buket Snack', 'harga' => 100000, 'kategori' => 'Buket Snack', 'tersedia' => true, 'deskripsi' => 'Buket snack coklat + bunga artificial.', 'gambar' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600&q=80', 'best' => true],
            ['id' => 6, 'nama' => 'Buket Balon', 'harga' => 120000, 'kategori' => 'Buket Snack', 'tersedia' => true, 'deskripsi' => 'Buket balon + bunga, cocok untuk surprise.', 'gambar' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&q=80', 'best' => false],
            ['id' => 7, 'nama' => 'Buket Skincare', 'harga' => 180000, 'kategori' => 'Buket Snack', 'tersedia' => true, 'deskripsi' => 'Buket skincare + bunga.', 'gambar' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=600&q=80', 'best' => false],
            ['id' => 8, 'nama' => 'Buket Uang', 'harga' => 150000, 'kategori' => 'Buket Uang', 'tersedia' => false, 'deskripsi' => 'Buket uang 20 lembar, Pre-order H-2.', 'gambar' => 'https://images.unsplash.com/photo-1553729459-efe14ef6055d?w=600&q=80', 'best' => false],
            ['id' => 9, 'nama' => 'Buket Uang + Bunga', 'harga' => 200000, 'kategori' => 'Buket Uang', 'tersedia' => true, 'deskripsi' => 'Kombinasi uang + mawar asli.', 'gambar' => 'https://images.unsplash.com/photo-1607083206968-13611e3d76db?w=600&q=80', 'best' => false],
            ['id' => 10, 'nama' => 'Bunga Meja', 'harga' => 60000, 'kategori' => 'Dekorasi', 'tersedia' => true, 'deskripsi' => 'Rangkaian bunga segar di vas kaca.', 'gambar' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80', 'best' => false],
            ['id' => 11, 'nama' => 'Standing Flower', 'harga' => 350000, 'kategori' => 'Dekorasi', 'tersedia' => true, 'deskripsi' => 'Papan bunga standing untuk grand opening.', 'gambar' => 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=600&q=80', 'best' => false],
            ['id' => 12, 'nama' => 'Box Flower', 'harga' => 130000, 'kategori' => 'Dekorasi', 'tersedia' => true, 'deskripsi' => 'Bunga mawar di dalam box cantik.', 'gambar' => 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&q=80', 'best' => false],
        ];
    }

    public function home()
    {
        $best = collect($this->dataMenu())->where('best', true)->values();
        return view('home', compact('best'));
    }

    public function index()
    {
        $kategori = request('kategori');
        $semua = $this->dataMenu();
        $daftarMenu = $kategori ? collect($semua)->where('kategori', $kategori)->values()->all() : $semua;
        $daftarKategori = collect($semua)->pluck('kategori')->unique()->values();
        return view('menu.index', compact('daftarMenu', 'daftarKategori', 'kategori'));
    }

    public function show(int $id)
    {
        $menu = collect($this->dataMenu())->firstWhere('id', $id);
        abort_if(! $menu, 404);
        return view('menu.show', compact('menu'));
    }
    public function store()
{
    $validated = request()->validate([
        'nama' => 'required|min:3',
        'email' => 'required|email',
        'telepon' => 'required|numeric|digits_between:10,13',
        'menu' => 'required',
        'jumlah' => 'required|numeric|min:1',
        'metode' => 'required',
    ], [
        'nama.required' => 'Nama wajib diisi.',
        'nama.min' => 'Nama minimal 3 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Email wajib diisi.',
        'telepon.required' => 'Nomor telepon wajib diisi.',
        'telepon.numeric' => 'Nomor telepon hanya boleh menggunakan angka.',
        'telepon.digits_between' => 'Nomor telepon harus terdiri dari 10 sampai 13 digit.',
        'menu.required' => 'Bunga wajib dipilih.',
        'metode.required' => 'Metode pembayaran wajib dipilih.',
    ]);

    return back()->with('success', "Terima kasih, {$validated['nama']}! Pesanan {$validated['jumlah']} bunga {$validated['menu']} berhasil disimpan.");
}
}