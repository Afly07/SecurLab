<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\EvaluasiSus;
use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use App\Services\KalkulatorRisetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluasiSusController extends Controller
{
    /**
     * Daftar 10 butir baku System Usability Scale (SUS) dalam Bahasa Indonesia.
     *
     * @return array<int, string>
     */
    private function daftarPernyataanSus(): array
    {
        return [
            1 => 'Saya rasa saya akan sering menggunakan sistem SecurLab ini untuk belajar keamanan informasi.',
            2 => 'Saya merasa sistem SecurLab ini terlalu rumit padahal seharusnya dapat dibuat lebih sederhana.',
            3 => 'Saya merasa sistem SecurLab ini mudah digunakan.',
            4 => 'Saya rasa saya membutuhkan bantuan orang teknis untuk dapat menggunakan sistem SecurLab ini.',
            5 => 'Saya menemukan berbagai fitur (modul edukasi, simulasi 2D, kuesioner) dalam sistem ini terintegrasi dengan baik.',
            6 => 'Saya merasa terlalu banyak ketidakkonsistenan tampilan atau alur dalam sistem SecurLab ini.',
            7 => 'Saya membayangkan sebagian besar mahasiswa akan dapat belajar menggunakan sistem ini dengan sangat cepat.',
            8 => 'Saya merasa sistem SecurLab ini sangat kaku dan merepotkan untuk digunakan.',
            9 => 'Saya merasa sangat percaya diri dan nyaman saat menggunakan sistem SecurLab ini.',
            10 => 'Saya perlu mempelajari banyak hal terlebih dahulu sebelum dapat mulai menggunakan sistem SecurLab ini.',
        ];
    }

    /**
     * Tampilkan form Evaluasi SUS atau Ringkasan Sesi Akhir apabila sudah mengisi.
     */
    public function index(Request $request, KalkulatorRisetService $kalkulator): View
    {
        $mahasiswa = $request->user();
        $mahasiswa->load([
            'jawabanKab.pertanyaanKab',
            'riwayatSimulasi.opsiSimulasi.skenarioSimulasi.kategoriAncaman',
            'evaluasiSus',
        ]);

        $pernyataanSus = $this->daftarPernyataanSus();
        $evaluasi = $mahasiswa->evaluasiSus;

        $totalPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->count();
        $totalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();
        $ringkasan = $kalkulator->ringkasanMahasiswa($mahasiswa, $totalPertanyaan, $totalSkenario);

        return view('mahasiswa.sus.index', compact(
            'mahasiswa',
            'pernyataanSus',
            'evaluasi',
            'ringkasan'
        ));
    }

    /**
     * Simpan jawaban p1 - p10 Evaluasi SUS mahasiswa.
     */
    public function store(Request $request): RedirectResponse
    {
        $mahasiswa = $request->user();

        if ($mahasiswa->sudahEvaluasiSus()) {
            return redirect()
                ->route('mahasiswa.evaluasi-sus.index')
                ->with('peringatan', 'Anda sudah pernah mengirimkan Evaluasi SUS.');
        }

        $aturan = [
            'komentar_saran' => ['nullable', 'string', 'max:1000'],
        ];
        $pesan = [];

        for ($i = 1; $i <= 10; $i++) {
            $aturan["p{$i}"] = ['required', 'integer', 'between:1,5'];
            $pesan["p{$i}.required"] = "Pernyataan SUS nomor {$i} wajib diisi.";
            $pesan["p{$i}.between"] = "Nilai pernyataan SUS nomor {$i} harus antara 1 sampai 5.";
        }

        $tervalidasi = $request->validate($aturan, $pesan);

        EvaluasiSus::query()->create([
            'user_id' => $mahasiswa->id,
            'p1' => (int) $tervalidasi['p1'],
            'p2' => (int) $tervalidasi['p2'],
            'p3' => (int) $tervalidasi['p3'],
            'p4' => (int) $tervalidasi['p4'],
            'p5' => (int) $tervalidasi['p5'],
            'p6' => (int) $tervalidasi['p6'],
            'p7' => (int) $tervalidasi['p7'],
            'p8' => (int) $tervalidasi['p8'],
            'p9' => (int) $tervalidasi['p9'],
            'p10' => (int) $tervalidasi['p10'],
            'komentar_saran' => $tervalidasi['komentar_saran'] ?? null,
            'waktu_isi' => now(),
        ]);

        return redirect()
            ->route('mahasiswa.evaluasi-sus.index')
            ->with('berhasil', 'Evaluasi SUS berhasil disimpan! Seluruh 5 tahapan pembelajaran SecurLab telah tuntas.');
    }
}
