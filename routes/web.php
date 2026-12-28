<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Rute halaman publik portal Akademi Kebidanan Cendekia Medika
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/program-studi', [PublicController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('fasilitas');

Route::get('/berita', [PublicController::class, 'daftarBerita'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('berita.show');

Route::get('/pengabdian', [PublicController::class, 'daftarPengabdian'])->name('pengabdian.index');
Route::get('/pengabdian/{slug}', [PublicController::class, 'detailPengabdian'])->name('pengabdian.show');
