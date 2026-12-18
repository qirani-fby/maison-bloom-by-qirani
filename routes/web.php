<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');
Route::get('/pesan', function () { return view('pesan'); })->name('pesan.create');
Route::get('/kontak', function () { return view('kontak'); })->name('kontak');
Route::get('/tentang', function () { return view('tentang'); })->name('tentang');
Route::get('/pesan', function () { return view('pesan'); })->name('pesan.create');
Route::post('/pesan', [MenuController::class, 'store'])->name('pesan.store');
