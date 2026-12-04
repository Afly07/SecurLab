<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekTahapMahasiswa
{
    /**
     * Kunci akses tahapan secara sekuensial berdasarkan progres mahasiswa.
     */
    public function handle(Request $request, Closure $next, string $gerbang): Response
    {
        $mahasiswa = $request->user();

        if (! $mahasiswa) {
            return redirect()->route('masuk');
        }

        if ($gerbang === 'setelah_pre_test') {
            if (! $mahasiswa->sudahPreTest()) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'pre_test')
                    ->with('peringatan', 'Silakan selesaikan Tahap 1 (Pre-Test KAB) terlebih dahulu untuk membuka Modul Edukasi dan Arena Simulasi.');
            }
        }

        if ($gerbang === 'kab' && $request->route('tahap') === 'post_test') {
            $gerbang = 'buka_post_test';
        }

        if ($gerbang === 'buka_post_test') {
            if (! $mahasiswa->sudahPreTest()) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'pre_test')
                    ->with('peringatan', 'Silakan selesaikan Pre-Test KAB terlebih dahulu.');
            }

            if (! $mahasiswa->sudahSelesaiSemuaSimulasi()) {
                return redirect()
                    ->route('mahasiswa.simulasi.index')
                    ->with('peringatan', 'Post-Test KAB hanya terbuka setelah seluruh skenario simulasi selesai dikerjakan.');
            }
        }

        if ($gerbang === 'buka_sus') {
            if (! $mahasiswa->sudahPreTest()) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'pre_test')
                    ->with('peringatan', 'Silakan selesaikan Pre-Test KAB terlebih dahulu.');
            }

            if (! $mahasiswa->sudahSelesaiSemuaSimulasi()) {
                return redirect()
                    ->route('mahasiswa.simulasi.index')
                    ->with('peringatan', 'Silakan selesaikan seluruh skenario simulasi terlebih dahulu.');
            }

            if (! $mahasiswa->sudahPostTest()) {
                return redirect()
                    ->route('mahasiswa.kab.tampil', 'post_test')
                    ->with('peringatan', 'Evaluasi SUS hanya terbuka setelah Anda menyelesaikan Tahap 4 (Post-Test KAB).');
            }
        }

        return $next($request);
    }
}
