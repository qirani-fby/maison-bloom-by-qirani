<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = [
    ['nama' => 'Indomie Goreng', 'harga' => 3500, 'stok' => 50],
    ['nama' => 'Aqua 600ml', 'harga' => 4000, 'stok' => 30],
    ['nama' => 'Kopi Kapal Api', 'harga' => 2000, 'stok' => 100],
    ['nama' => 'Roti Aoka', 'harga' => 2500, 'stok' => 20],
    // 3 menu baru
    ['nama' => 'Sari Roti', 'harga' => 5000, 'stok' => 0],
    ['nama' => 'Teh Pucuk', 'harga' => 3500, 'stok' => 15],
    ['nama' => 'SilverQueen', 'harga' => 12000, 'stok' => 10],
];