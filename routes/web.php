<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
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

// Autentikasi panel admin (tanpa registrasi publik)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Area panel admin dengan pembatasan peran
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Admin dan editor dapat membuka dashboard.
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    // Hanya admin yang dapat membuka manajemen pengguna.
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    });
});
