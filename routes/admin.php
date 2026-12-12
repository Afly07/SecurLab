<?php

use App\Http\Controllers\Admin\DasborController;
use App\Http\Controllers\Admin\KategoriAncamanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\ModulEdukasiController;
use App\Http\Controllers\Admin\PertanyaanKabController;
use App\Http\Controllers\Admin\SkenarioSimulasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'peran:admin'])
    ->group(function (): void {
        Route::get('/dasbor', [DasborController::class, 'index'])->name('dasbor');

        Route::resource('kategori-ancaman', KategoriAncamanController::class)
            ->parameters(['kategori-ancaman' => 'kategoriAncaman']);

        Route::resource('modul-edukasi', ModulEdukasiController::class)
            ->parameters(['modul-edukasi' => 'modulEdukasi']);

        Route::resource('skenario-simulasi', SkenarioSimulasiController::class)
            ->parameters(['skenario-simulasi' => 'skenarioSimulasi']);

        Route::resource('pertanyaan-kab', PertanyaanKabController::class)
            ->parameters(['pertanyaan-kab' => 'pertanyaanKab']);

        Route::resource('mahasiswa', MahasiswaController::class)
            ->parameters(['mahasiswa' => 'mahasiswa']);

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/toggle-retensi', [LaporanController::class, 'toggleRetensi'])->name('laporan.toggle-retensi');
        Route::get('/laporan/ekspor/{format}', [LaporanController::class, 'ekspor'])
            ->whereIn('format', ['csv', 'pdf'])
            ->name('laporan.ekspor');
    });
