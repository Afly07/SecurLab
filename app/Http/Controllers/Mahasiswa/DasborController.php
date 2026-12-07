<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ModulEdukasi;
use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use App\Services\KalkulatorRisetService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DasborController extends Controller
{
    /**
     * Tampilkan peta progres 5 tahap pembelajaran mahasiswa.
     */
    public function index(Request $request, KalkulatorRisetService $kalkulator): View
    {
        $mahasiswa = $request->user();
        $mahasiswa->load(['jawabanKab.pertanyaanKab', 'riwayatSimulasi.opsiSimulasi', 'evaluasiSus']);

        $totalPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->count();
        $totalModul = ModulEdukasi::query()->where('status_aktif', true)->count();
        $totalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();

        $ringkasan = $kalkulator->ringkasanMahasiswa($mahasiswa, $totalPertanyaan, $totalSkenario);

        return view('mahasiswa.dasbor', compact(
            'mahasiswa',
            'totalPertanyaan',
            'totalModul',
            'totalSkenario',
            'ringkasan'
        ));
    }
}
