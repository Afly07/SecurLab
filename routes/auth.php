<?php

use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AutentikasiController::class, 'beranda'])->name('beranda');

Route::middleware('guest')->group(function (): void {
    Route::get('/daftar', [AutentikasiController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AutentikasiController::class, 'daftar'])->name('daftar.simpan');

    Route::get('/masuk', [AutentikasiController::class, 'formMasuk'])->name('masuk');
    Route::post('/masuk', [AutentikasiController::class, 'masuk'])
        ->middleware('throttle:masuk')
        ->name('masuk.proses');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/sandi', [ProfilController::class, 'updateSandi'])->name('profil.sandi');

    Route::post('/keluar', [AutentikasiController::class, 'keluar'])->name('keluar');
});
