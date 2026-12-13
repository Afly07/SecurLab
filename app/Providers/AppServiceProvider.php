<?php

namespace App\Providers;

use App\Services\KalkulatorRisetService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan KalkulatorRisetService sebagai scoped singleton per siklus HTTP request (FR-04).
     */
    public function register(): void
    {
        $this->app->scoped(KalkulatorRisetService::class, fn () => new KalkulatorRisetService);
    }

    /**
     * Bootstrap layanan aplikasi.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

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

        RateLimiter::for('lupa-sandi', function (Request $request) {
            $kunci = Str::transliterate(Str::lower($request->string('email')->toString()).'|'.$request->ip());

            return Limit::perMinute(5)->by($kunci)->response(function () {
                return back()
                    ->withInput()
                    ->withErrors([
                        'email' => 'Terlalu banyak permintaan pemulihan kata sandi. Silakan tunggu 1 menit.',
                    ]);
            });
        });

        View::composer('layouts.mahasiswa', function ($view): void {
            $pengguna = Auth::user();

            if (! $pengguna || ! $pengguna->adalahMahasiswa()) {
                return;
            }

            $kalkulator = app(KalkulatorRisetService::class);
            $view->with('progresNavigasi', $kalkulator->progresNavigasiMahasiswa($pengguna));
        });
    }
}
