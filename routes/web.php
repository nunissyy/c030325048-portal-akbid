<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\HalamanController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PengabdianController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\TautanController;
use App\Http\Controllers\Admin\TestimoniController;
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
    // Admin dan editor dapat membuka dashboard, berita, dan pengumuman.
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
        Route::get('/berita/tambah', [BeritaController::class, 'create'])->name('berita.create');
        Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::get('/berita/{post}/sunting', [BeritaController::class, 'edit'])->name('berita.edit');
        Route::put('/berita/{post}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/berita/{post}', [BeritaController::class, 'destroy'])->name('berita.destroy');

        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/tambah', [PengumumanController::class, 'create'])->name('pengumuman.create');
        Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
        Route::get('/pengumuman/{post}/sunting', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
        Route::put('/pengumuman/{post}', [PengumumanController::class, 'update'])->name('pengumuman.update');
        Route::delete('/pengumuman/{post}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
    });

    // Hanya admin yang dapat mengelola modul lainnya dan pengguna.
    Route::middleware('role:admin')->group(function () {
        Route::get('/hero-slider', [HeroSlideController::class, 'index'])->name('hero-slider.index');
        Route::get('/hero-slider/tambah', [HeroSlideController::class, 'create'])->name('hero-slider.create');
        Route::post('/hero-slider', [HeroSlideController::class, 'store'])->name('hero-slider.store');
        Route::get('/hero-slider/{heroSlide}/sunting', [HeroSlideController::class, 'edit'])->name('hero-slider.edit');
        Route::put('/hero-slider/{heroSlide}', [HeroSlideController::class, 'update'])->name('hero-slider.update');
        Route::delete('/hero-slider/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('hero-slider.destroy');

        Route::get('/sambutan', [HalamanController::class, 'editSambutan'])->name('sambutan.edit');
        Route::put('/sambutan', [HalamanController::class, 'updateSambutan'])->name('sambutan.update');

        Route::get('/visi-misi', [HalamanController::class, 'editVisiMisi'])->name('visi-misi.edit');
        Route::put('/visi-misi', [HalamanController::class, 'updateVisiMisi'])->name('visi-misi.update');

        Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi.index');
        Route::get('/program-studi/tambah', [ProgramStudiController::class, 'create'])->name('program-studi.create');
        Route::post('/program-studi', [ProgramStudiController::class, 'store'])->name('program-studi.store');
        Route::get('/program-studi/{programStudi}/sunting', [ProgramStudiController::class, 'edit'])->name('program-studi.edit');
        Route::put('/program-studi/{programStudi}', [ProgramStudiController::class, 'update'])->name('program-studi.update');
        Route::delete('/program-studi/{programStudi}', [ProgramStudiController::class, 'destroy'])->name('program-studi.destroy');

        Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
        Route::get('/fasilitas/tambah', [FasilitasController::class, 'create'])->name('fasilitas.create');
        Route::post('/fasilitas', [FasilitasController::class, 'store'])->name('fasilitas.store');
        Route::get('/fasilitas/{fasilitas}/sunting', [FasilitasController::class, 'edit'])->name('fasilitas.edit');
        Route::put('/fasilitas/{fasilitas}', [FasilitasController::class, 'update'])->name('fasilitas.update');
        Route::delete('/fasilitas/{fasilitas}', [FasilitasController::class, 'destroy'])->name('fasilitas.destroy');

        Route::get('/testimoni', [TestimoniController::class, 'index'])->name('testimoni.index');
        Route::get('/testimoni/tambah', [TestimoniController::class, 'create'])->name('testimoni.create');
        Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');
        Route::get('/testimoni/{testimoni}/sunting', [TestimoniController::class, 'edit'])->name('testimoni.edit');
        Route::put('/testimoni/{testimoni}', [TestimoniController::class, 'update'])->name('testimoni.update');
        Route::delete('/testimoni/{testimoni}', [TestimoniController::class, 'destroy'])->name('testimoni.destroy');

        Route::get('/tautan', [TautanController::class, 'index'])->name('tautan.index');
        Route::get('/tautan/tambah', [TautanController::class, 'create'])->name('tautan.create');
        Route::post('/tautan', [TautanController::class, 'store'])->name('tautan.store');
        Route::get('/tautan/{tautan}/sunting', [TautanController::class, 'edit'])->name('tautan.edit');
        Route::put('/tautan/{tautan}', [TautanController::class, 'update'])->name('tautan.update');
        Route::delete('/tautan/{tautan}', [TautanController::class, 'destroy'])->name('tautan.destroy');

        Route::get('/pengabdian', [PengabdianController::class, 'index'])->name('pengabdian.index');
        Route::get('/pengabdian/tambah', [PengabdianController::class, 'create'])->name('pengabdian.create');
        Route::post('/pengabdian', [PengabdianController::class, 'store'])->name('pengabdian.store');
        Route::get('/pengabdian/{pengabdian}/sunting', [PengabdianController::class, 'edit'])->name('pengabdian.edit');
        Route::put('/pengabdian/{pengabdian}', [PengabdianController::class, 'update'])->name('pengabdian.update');
        Route::delete('/pengabdian/{pengabdian}', [PengabdianController::class, 'destroy'])->name('pengabdian.destroy');

        Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/tambah', [UserController::class, 'create'])->name('pengguna.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/{pengguna}/sunting', [UserController::class, 'edit'])->name('pengguna.edit');
        Route::put('/pengguna/{pengguna}', [UserController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{pengguna}', [UserController::class, 'destroy'])->name('pengguna.destroy');
    });
});
