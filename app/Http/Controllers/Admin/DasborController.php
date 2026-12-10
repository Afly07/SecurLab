<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EvaluasiSus;
use App\Models\PertanyaanKab;
use App\Models\RiwayatSimulasi;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use App\Services\KalkulatorRisetService;
use Illuminate\View\View;

class DasborController extends Controller
{
    /**
     * Tampilkan kartu KPI analitik dan ringkasan performa mahasiswa pada Dasbor Admin.
     */
    public function index(KalkulatorRisetService $kalkulator): View
    {
        $totalPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->count();
        $totalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();

        $daftarMahasiswa = User::query()
            ->with(['jawabanKab.pertanyaanKab', 'riwayatSimulasi.opsiSimulasi', 'evaluasiSus'])
            ->where('peran', 'mahasiswa')
            ->get();

        $totalMahasiswa = $daftarMahasiswa->count();
        $selesaiLimaTahap = 0;

        foreach ($daftarMahasiswa as $mhs) {
            $ringkasan = $kalkulator->ringkasanMahasiswa($mhs, $totalPertanyaan, $totalSkenario);
            if ($ringkasan['selesai_semua']) {
                $selesaiLimaTahap++;
            }
        }

        $semuaRiwayat = RiwayatSimulasi::query()->with('opsiSimulasi')->get();
        $rataSkorSimulasi = $semuaRiwayat->isNotEmpty()
            ? round((float) $semuaRiwayat->avg(fn ($r) => (int) ($r->opsiSimulasi?->bobot_skor ?? 0)), 2)
            : 0.0;

        $daftarSus = EvaluasiSus::query()->get();
        $rataSus = $daftarSus->isNotEmpty()
            ? round((float) $daftarSus->avg(fn (EvaluasiSus $e) => $e->skor_sus), 2)
            : 0.0;

        $distribusiSus = [
            'Acceptable' => $daftarSus->where('kategori_kelayakan', 'Acceptable')->count(),
            'Marginal' => $daftarSus->where('kategori_kelayakan', 'Marginal')->count(),
            'Not Acceptable' => $daftarSus->where('kategori_kelayakan', 'Not Acceptable')->count(),
        ];

        $statistikSkenario = SkenarioSimulasi::query()
            ->with(['kategoriAncaman', 'opsiSimulasi.riwayatSimulasi'])
            ->orderBy('urutan')
            ->get()
            ->map(function (SkenarioSimulasi $skenario): array {
                $semuaPercobaan = $skenario->opsiSimulasi->flatMap->riwayatSimulasi;
                $jumlahPeserta = $semuaPercobaan->count();
                $rataSkor = $jumlahPeserta > 0
                    ? round((float) $skenario->opsiSimulasi->sum(fn ($o) => $o->bobot_skor * $o->riwayatSimulasi->count()) / $jumlahPeserta, 1)
                    : 0.0;

                return [
                    'kode' => $skenario->kode_skenario,
                    'judul' => $skenario->judul_skenario,
                    'kategori' => $skenario->kategoriAncaman?->kode_kategori ?? '-',
                    'peserta' => $jumlahPeserta,
                    'rata_skor' => $rataSkor,
                ];
            });

        return view('admin.dasbor', compact(
            'totalMahasiswa',
            'selesaiLimaTahap',
            'rataSkorSimulasi',
            'rataSus',
            'distribusiSus',
            'statistikSkenario'
        ));
    }
}
