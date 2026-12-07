<?php

namespace App\Services;

use App\Models\JawabanKab;
use App\Models\User;
use Illuminate\Support\Collection;

class KalkulatorRisetService
{
    /**
     * Hitung indeks dimensi KAB (Knowledge, Attitude, Behavior) untuk tahap tertentu.
     * Rumus PRD: (Total Skor Dimensi / 25) * 100.
     *
     * @param  Collection<int, JawabanKab>  $daftarJawaban
     * @return array{knowledge: float, attitude: float, behavior: float, rata_rata: float, lengkap: bool}
     */
    public function hitungIndeksKab(Collection $daftarJawaban, string $tahap, int $targetPertanyaan = 15): array
    {
        $jawabanTahap = $daftarJawaban->where('tahap', $tahap);

        $skorKnowledge = (int) $jawabanTahap
            ->filter(fn ($j) => $j->pertanyaanKab?->dimensi === 'knowledge')
            ->sum('nilai_likert');

        $skorAttitude = (int) $jawabanTahap
            ->filter(fn ($j) => $j->pertanyaanKab?->dimensi === 'attitude')
            ->sum('nilai_likert');

        $skorBehavior = (int) $jawabanTahap
            ->filter(fn ($j) => $j->pertanyaanKab?->dimensi === 'behavior')
            ->sum('nilai_likert');

        $indeksK = round(($skorKnowledge / 25) * 100, 2);
        $indeksA = round(($skorAttitude / 25) * 100, 2);
        $indeksB = round(($skorBehavior / 25) * 100, 2);
        $rataRata = round(($indeksK + $indeksA + $indeksB) / 3, 2);

        return [
            'knowledge' => $indeksK,
            'attitude' => $indeksA,
            'behavior' => $indeksB,
            'rata_rata' => $rataRata,
            'lengkap' => $targetPertanyaan > 0 && $jawabanTahap->count() >= $targetPertanyaan,
        ];
    }

    /**
     * Hitung ringkasan analitik lengkap satu mahasiswa (Pre-Test, Post-Test, Simulasi, Knowing-Doing Gap, SUS).
     *
     * @return array<string, mixed>
     */
    public function ringkasanMahasiswa(User $mahasiswa, int $targetPertanyaan = 15, int $targetSkenario = 6): array
    {
        $jawaban = $mahasiswa->relationLoaded('jawabanKab')
            ? $mahasiswa->jawabanKab
            : $mahasiswa->jawabanKab()->with('pertanyaanKab')->get();

        $riwayat = $mahasiswa->relationLoaded('riwayatSimulasi')
            ? $mahasiswa->riwayatSimulasi
            : $mahasiswa->riwayatSimulasi()->with('opsiSimulasi.skenarioSimulasi')->get();

        $evaluasiSus = $mahasiswa->relationLoaded('evaluasiSus')
            ? $mahasiswa->evaluasiSus
            : $mahasiswa->evaluasiSus;

        $preTest = $this->hitungIndeksKab($jawaban, 'pre_test', $targetPertanyaan);
        $postTest = $this->hitungIndeksKab($jawaban, 'post_test', $targetPertanyaan);

        $jumlahSimulasi = $riwayat
            ->pluck('opsiSimulasi.skenario_simulasi_id')
            ->filter()
            ->unique()
            ->count();

        $rataSimulasi = $riwayat->isNotEmpty()
            ? round((float) $riwayat->avg(fn ($r) => (int) ($r->opsiSimulasi?->bobot_skor ?? 0)), 2)
            : null;

        $knowingDoingGap = ($preTest['lengkap'] && $rataSimulasi !== null)
            ? round($preTest['behavior'] - $rataSimulasi, 2)
            : null;

        $skorSus = $evaluasiSus?->skor_sus;
        $kategoriSus = $evaluasiSus?->kategori_kelayakan;

        $selesaiLimaTahap = $preTest['lengkap']
            && ($targetSkenario > 0 && $jumlahSimulasi >= $targetSkenario)
            && $postTest['lengkap']
            && $evaluasiSus !== null;

        return [
            'pre_test' => $preTest,
            'post_test' => $postTest,
            'jumlah_simulasi' => $jumlahSimulasi,
            'target_skenario' => $targetSkenario,
            'rata_simulasi' => $rataSimulasi,
            'knowing_doing_gap' => $knowingDoingGap,
            'skor_sus' => $skorSus,
            'kategori_sus' => $kategoriSus,
            'selesai_semua' => $selesaiLimaTahap,
        ];
    }
}
