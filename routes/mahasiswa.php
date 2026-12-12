<?php

use App\Http\Controllers\Mahasiswa\DasborController;
use App\Http\Controllers\Mahasiswa\EvaluasiSusController;
use App\Http\Controllers\Mahasiswa\KuesionerKabController;
use App\Http\Controllers\Mahasiswa\ModulController;
use App\Http\Controllers\Mahasiswa\SimulasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('mahasiswa')
    ->name('mahasiswa.')
    ->middleware(['auth', 'peran:mahasiswa'])
    ->group(function (): void {
        Route::get('/dasbor', [DasborController::class, 'index'])->name('dasbor');

        Route::middleware('tahap:kab')->group(function (): void {
            Route::get('/kab/{tahap}', [KuesionerKabController::class, 'show'])
                ->whereIn('tahap', ['pre_test', 'post_test', 'retensi'])
                ->name('kab.tampil');

            Route::post('/kab/{tahap}', [KuesionerKabController::class, 'store'])
                ->whereIn('tahap', ['pre_test', 'post_test', 'retensi'])
                ->name('kab.simpan');
        });

        Route::middleware('tahap:setelah_pre_test')->group(function (): void {
            Route::get('/modul', [ModulController::class, 'index'])->name('modul.index');
            Route::get('/modul/{slug}', [ModulController::class, 'show'])->name('modul.show');

            Route::get('/simulasi', [SimulasiController::class, 'index'])->name('simulasi.index');
            Route::get('/simulasi/{kode_skenario}', [SimulasiController::class, 'show'])->name('simulasi.show');
            Route::post('/simulasi/{kode_skenario}', [SimulasiController::class, 'store'])->name('simulasi.store');
        });

        Route::middleware('tahap:buka_sus')->group(function (): void {
            Route::get('/evaluasi-sus', [EvaluasiSusController::class, 'index'])->name('evaluasi-sus.index');
            Route::post('/evaluasi-sus', [EvaluasiSusController::class, 'store'])->name('evaluasi-sus.store');
        });
    });
