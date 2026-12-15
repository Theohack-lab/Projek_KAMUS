<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamusController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TerjemahController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MisiController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\LigaController;

Route::redirect('/', '/dashboard');

// Tamu (belum masuk)
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar.simpan');
});

// Pengguna yang sudah masuk
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kamus', [KamusController::class, 'index'])->name('kamus');

    Route::get('/terjemah', [TerjemahController::class, 'index'])->name('terjemah');
    Route::post('/terjemah', [TerjemahController::class, 'proses'])->name('terjemah.proses');

    Route::get('/level/{bagian}/{level}', [LevelController::class, 'tampil'])->whereNumber('level')->name('level');
    Route::post('/level/{bagian}/{level}', [LevelController::class, 'selesai'])->whereNumber('level')->name('level.selesai');

    Route::get('/peringkat', [LigaController::class, 'index'])->name('peringkat');

    Route::get('/misi', [MisiController::class, 'index'])->name('misi');
    Route::post('/misi/{kode}/klaim', [MisiController::class, 'klaim'])->name('misi.klaim');

    Route::get('/toko', [TokoController::class, 'index'])->name('toko');
    Route::post('/toko/beli', [TokoController::class, 'beli'])->name('toko.beli');
    Route::post('/toko/ramuan', [TokoController::class, 'ramuan'])->name('toko.ramuan');

    Route::get('/belajar', [BelajarController::class, 'index'])->name('belajar');
    Route::post('/belajar/tandai', [BelajarController::class, 'tandai'])->name('belajar.tandai');
    Route::get('/belajar/{kategori}', [BelajarController::class, 'kartu'])->name('belajar.kartu');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});
