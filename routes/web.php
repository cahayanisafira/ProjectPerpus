<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/* PUBLIK */
Route::get('/', [HomeController::class, 'index']);
Route::get('/search', [HomeController::class, 'search']);

/* AUTH */
Auth::routes();

/* ADMIN */
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    /* ======================
       BUKU
       ====================== */
    Route::get('/buku', [AdminController::class, 'buku']);
    Route::post('/buku', [AdminController::class, 'storeBuku']);
    Route::get('/buku/{id}/edit', [AdminController::class, 'editBuku']);
    Route::post('/buku/{id}/update', [AdminController::class, 'updateBuku']);
    Route::get('/buku/{id}/hapus', [AdminController::class, 'deleteBuku']);

    /* ======================
       SISWA
       ====================== */
    Route::get('/siswa', [AdminController::class, 'siswa']);
    Route::post('/siswa/simpan', [AdminController::class, 'storeSiswa']);
    Route::get('/siswa/{id}/edit', [AdminController::class, 'editSiswa']);
    Route::post('/siswa/{id}/update', [AdminController::class, 'updateSiswa']);
    Route::get('/siswa/{id}/hapus', [AdminController::class, 'deleteSiswa']);

   /* ======================
   PEMINJAMAN
   ====================== */
Route::get('/peminjaman', [AdminController::class, 'peminjaman'])
    ->name('peminjaman.index');

Route::post('/peminjaman', [AdminController::class, 'storePeminjaman'])
    ->name('peminjaman.store');

Route::get('/peminjaman/{id}/kembali', [AdminController::class, 'kembalikan'])
    ->name('peminjaman.kembali');

Route::delete('/peminjaman/{id}', [AdminController::class, 'hapusPeminjaman'])
    ->name('peminjaman.destroy');
    
Route::post('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
    ->name('peminjaman.kembalikan');

});
