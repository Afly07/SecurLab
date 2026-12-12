<?php

namespace App\Http\Middleware;

use App\Services\KalkulatorRisetService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekTahapMahasiswa
{
    public function __construct(
        private readonly KalkulatorRisetService $kalkulator
    ) {}

    /**
     * Kunci akses tahapan secara sekuensial berdasarkan progres termemoisasi mahasiswa (FR-04 & FR-06).
     */
    public function handle(Request $request, Closure $next, string $gerbang): Response
    {
        $mahasiswa = $request->user();

        if (! $mahasiswa) {
            return redirect()->route('masuk');
        }

        $progres = $this->kalkulator->progresNavigasiMahasiswa($mahasiswa);

        if ($gerbang === 'setelah_pre_test') {
            if (! $progres['sudah_pre_test']) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'pre_test')
                    ->with('peringatan', 'Silakan selesaikan Tahap 1 (Pre-Test KAB) terlebih dahulu untuk membuka Modul Edukasi dan Arena Simulasi.');
            }
        }

        if ($gerbang === 'kab') {
            $tahapKab = (string) $request->route('tahap');
            if ($tahapKab === 'post_test') {
                $gerbang = 'buka_post_test';
            } elseif ($tahapKab === 'retensi') {
                $gerbang = 'buka_retensi';
            }
        }

        if ($gerbang === 'buka_post_test') {
            if (! $progres['sudah_pre_test']) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'pre_test')
                    ->with('peringatan', 'Silakan selesaikan Pre-Test KAB terlebih dahulu.');
            }

            if (! $progres['semua_simulasi']) {
                return redirect()
                    ->route('mahasiswa.simulasi.index')
                    ->with('peringatan', 'Post-Test KAB hanya terbuka setelah seluruh skenario simulasi selesai dikerjakan.');
            }
        }

        if ($gerbang === 'buka_sus' || $gerbang === 'buka_retensi') {
            if (! $progres['sudah_pre_test']) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'pre_test')
                    ->with('peringatan', 'Silakan selesaikan Pre-Test KAB terlebih dahulu.');
            }

            if (! $progres['semua_simulasi']) {
                return redirect()
                    ->route('mahasiswa.simulasi.index')
                    ->with('peringatan', 'Silakan selesaikan seluruh skenario simulasi terlebih dahulu.');
            }

            if (! $progres['sudah_post_test']) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'post_test')
                    ->with('peringatan', 'Evaluasi SUS hanya terbuka setelah Anda menyelesaikan Tahap 4 (Post-Test KAB).');
            }

            if ($gerbang === 'buka_retensi' && ! $progres['sudah_sus']) {
                return redirect()
                    ->route('mahasiswa.evaluasi-sus.index')
                    ->with('peringatan', 'Post-Test Retensi KAB hanya terbuka setelah Anda menuntaskan Evaluasi SUS.');
            }
        }

        return $next($request);
    }
}
