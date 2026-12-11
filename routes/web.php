<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Publik: beranda dan unduh materi
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/materi/{materi}/unduh', [MateriController::class, 'unduh'])->name('materi.unduh');

// Tamu: login
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'form'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('login.proses');
});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // CRUD Materi (guru hanya bisa ubah/hapus materi miliknya, admin semua)
    Route::resource('materi', MateriController::class)->parameters(['materi' => 'materi']);

    // Master data: semua boleh melihat, hanya admin yang boleh mengubah
    Route::resource('mata-pelajaran', MataPelajaranController::class)
        ->parameters(['mata-pelajaran' => 'mapel'])->only(['index']);
    Route::resource('kategori', KategoriController::class)->only(['index']);

    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::resource('mata-pelajaran', MataPelajaranController::class)
            ->parameters(['mata-pelajaran' => 'mapel'])->except(['index', 'show']);
        Route::resource('kategori', KategoriController::class)->except(['index', 'show']);
    });

    // Laporan PDF
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});
