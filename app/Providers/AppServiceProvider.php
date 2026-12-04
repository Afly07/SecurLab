<?php

namespace App\Providers;

use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('masuk', function (Request $request) {
            $kunci = Str::transliterate(Str::lower($request->string('email')->toString()).'|'.$request->ip());

            return Limit::perMinute(8)->by($kunci)->response(function () {
                return back()
                    ->withInput()
                    ->withErrors([
                        'email' => 'Terlalu banyak percobaan masuk. Silakan tunggu 1 menit sebelum mencoba kembali.',
                    ]);
            });
        });

        View::composer('layouts.mahasiswa', function ($view): void {
            $pengguna = Auth::user();

            if (! $pengguna || ! $pengguna->adalahMahasiswa()) {
                return;
            }

            $totalPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->count();
            $totalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();
            $simulasiSelesai = $pengguna->jumlahSimulasiSelesai();
            $sudahPre = $pengguna->sudahPreTest($totalPertanyaan);
            $semuaSimulasi = $totalSkenario > 0 && $simulasiSelesai >= $totalSkenario;
            $sudahPost = $pengguna->sudahPostTest($totalPertanyaan);
            $sudahSus = $pengguna->sudahEvaluasiSus();

            $view->with('progresNavigasi', [
                'sudah_pre_test' => $sudahPre,
                'simulasi_selesai' => $simulasiSelesai,
                'total_skenario' => $totalSkenario,
                'semua_simulasi' => $semuaSimulasi,
                'sudah_post_test' => $sudahPost,
                'sudah_sus' => $sudahSus,
            ]);
        });
    }
}
