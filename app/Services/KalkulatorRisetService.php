<?php

namespace App\Services;

use App\Models\JawabanKab;
use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use Illuminate\Support\Collection;

class KalkulatorRisetService
{
    /**
     * Cache in-memory per siklus HTTP request untuk jumlah butir aktif per dimensi KAB.
     *
     * @var array{knowledge: int, attitude: int, behavior: int, total: int}|null
     */
    private ?array $memoButirKab = null;

    /**
     * Cache in-memory per siklus HTTP request untuk jumlah skenario aktif.
     */
    private ?int $memoTotalSkenario = null;

    /**
     * ID objek Request aktif untuk mereset memoization otomatis antar siklus HTTP request.
     */
    private ?int $idRequestAktif = null;

    /**
     * Cache in-memory per siklus HTTP request untuk progres navigasi mahasiswa berdasarkan user_id.
     *
     * @var array<int, array{sudah_pre_test: bool, simulasi_selesai: int, total_skenario: int, semua_simulasi: bool, sudah_post_test: bool, sudah_sus: bool, sudah_retensi: bool}>
     */
    private array $memoProgresPengguna = [];

    /**
     * Bersihkan memoization in-memory.
     */
    public function resetMemo(): void
    {
        $this->memoButirKab = null;
        $this->memoTotalSkenario = null;
        $this->memoProgresPengguna = [];
    }

    /**
     * Pastikan memo hanya bertahan dalam 1 objek HTTP Request yang sama.
     */
    private function sinkronkanSiklusRequest(): void
    {
        $idSekarang = app()->bound('request') ? spl_object_id(app('request')) : null;
        if ($this->idRequestAktif !== $idSekarang) {
            $this->resetMemo();
            $this->idRequestAktif = $idSekarang;
        }
    }

    /**
     * Ambil jumlah pertanyaan KAB aktif per dimensi dengan memoization in-memory.
     *
     * @return array{knowledge: int, attitude: int, behavior: int, total: int}
     */
    public function distribusiButirAktif(): array
    {
        $this->sinkronkanSiklusRequest();

        if ($this->memoButirKab !== null) {
            return $this->memoButirKab;
        }

        $kelompok = PertanyaanKab::query()
            ->where('status_aktif', true)
            ->selectRaw('dimensi, COUNT(*) as jumlah')
            ->groupBy('dimensi')
            ->pluck('jumlah', 'dimensi');

        $k = (int) ($kelompok['knowledge'] ?? 0);
        $a = (int) ($kelompok['attitude'] ?? 0);
        $b = (int) ($kelompok['behavior'] ?? 0);

        $this->memoButirKab = [
            'knowledge' => $k,
            'attitude' => $a,
            'behavior' => $b,
            'total' => $k + $a + $b,
        ];

        return $this->memoButirKab;
    }

    /**
     * Ambil jumlah skenario simulasi aktif dengan memoization in-memory.
     */
    public function totalSkenarioAktif(): int
    {
        $this->sinkronkanSiklusRequest();

        if ($this->memoTotalSkenario !== null) {
            return $this->memoTotalSkenario;
        }

        $this->memoTotalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();

        return $this->memoTotalSkenario;
    }

    /**
     * Ambil progres navigasi mahasiswa dengan memoization per siklus request (FR-04).
     *
     * @return array{sudah_pre_test: bool, simulasi_selesai: int, total_skenario: int, semua_simulasi: bool, sudah_post_test: bool, sudah_sus: bool, sudah_retensi: bool}
     */
    public function progresNavigasiMahasiswa(User $mahasiswa): array
    {
        $this->sinkronkanSiklusRequest();

        if (isset($this->memoProgresPengguna[$mahasiswa->id])) {
            return $this->memoProgresPengguna[$mahasiswa->id];
        }

        $distribusi = $this->distribusiButirAktif();
        $totalPertanyaan = $distribusi['total'];
        $totalSkenario = $this->totalSkenarioAktif();

        $simulasiSelesai = $mahasiswa->jumlahSimulasiSelesai();
        $sudahPre = $mahasiswa->sudahPreTest($totalPertanyaan);
        $semuaSimulasi = $totalSkenario > 0 && $simulasiSelesai >= $totalSkenario;
        $sudahPost = $mahasiswa->sudahPostTest($totalPertanyaan);
        $sudahSus = $mahasiswa->sudahEvaluasiSus();
        $sudahRetensi = $mahasiswa->sudahRetensi($totalPertanyaan);

        $this->memoProgresPengguna[$mahasiswa->id] = [
            'sudah_pre_test' => $sudahPre,
            'simulasi_selesai' => $simulasiSelesai,
            'total_skenario' => $totalSkenario,
            'semua_simulasi' => $semuaSimulasi,
            'sudah_post_test' => $sudahPost,
            'sudah_sus' => $sudahSus,
            'sudah_retensi' => $sudahRetensi,
        ];

        return $this->memoProgresPengguna[$mahasiswa->id];
    }

    /**
     * Hitung indeks dimensi KAB skala seragam 0–100% sesuai Proposal FINAL-v5 (PRD v3.0 FR-04):
     * - Knowledge (objektif_bs): (Total Benar / max(jumlahButirK, 1)) * 100
     * - Attitude & Behavior (likert_5 + reverse-coded): ((TotalEfektif - jumlahButir) / max(jumlahButir * 4, 1)) * 100
     *
     * @param  Collection<int, JawabanKab>  $daftarJawaban
     * @return array{knowledge: float, attitude: float, behavior: float, rata_rata: float, lengkap: bool}
     */
    public function hitungIndeksKab(Collection $daftarJawaban, string $tahap, ?int $targetPertanyaan = null): array
    {
        $distribusi = $this->distribusiButirAktif();
        $target = $targetPertanyaan ?? $distribusi['total'];

        $jawabanTahap = $daftarJawaban->where('tahap', $tahap);

        $butirK = $jawabanTahap->filter(fn ($j) => $j->pertanyaanKab?->dimensi === 'knowledge');
        $butirA = $jawabanTahap->filter(fn ($j) => $j->pertanyaanKab?->dimensi === 'attitude');
        $butirB = $jawabanTahap->filter(fn ($j) => $j->pertanyaanKab?->dimensi === 'behavior');

        $jumlahButirK = $distribusi['knowledge'] > 0 ? $distribusi['knowledge'] : $butirK->count();
        $jumlahButirA = $distribusi['attitude'] > 0 ? $distribusi['attitude'] : $butirA->count();
        $jumlahButirB = $distribusi['behavior'] > 0 ? $distribusi['behavior'] : $butirB->count();

        // 1. Knowledge Objektif (0–100%)
        if ($butirK->isEmpty()) {
            $indeksK = 0.0;
        } else {
            $totalBenarK = 0.0;
            foreach ($butirK as $j) {
                $p = $j->pertanyaanKab;
                if ($p && $p->tipe_jawaban === 'objektif_bs') {
                    $totalBenarK += ((bool) $j->nilai_likert === (bool) $p->kunci_benar) ? 1.0 : 0.0;
                } else {
                    $efektif = ($p && $p->skor_terbalik) ? (6 - (int) $j->nilai_likert) : (int) $j->nilai_likert;
                    $totalBenarK += max(0.0, ($efektif - 1) / 4);
                }
            }
            $indeksK = round(($totalBenarK / max($jumlahButirK, 1)) * 100, 2);
        }

        // 2. Attitude Min-Max 0–100% + Reverse-Coding
        $indeksA = $this->hitungMinMaxLikert($butirA, $jumlahButirA);

        // 3. Behavior Min-Max 0–100% + Reverse-Coding
        $indeksB = $this->hitungMinMaxLikert($butirB, $jumlahButirB);

        $rataRata = round(($indeksK + $indeksA + $indeksB) / 3, 2);

        return [
            'knowledge' => $indeksK,
            'attitude' => $indeksA,
            'behavior' => $indeksB,
            'rata_rata' => $rataRata,
            'lengkap' => $target > 0 && $jawabanTahap->count() >= $target,
        ];
    }

    /**
     * Hitung normalisasi Min-Max 0–100% untuk butir Likert 1–5 dengan dukungan reverse-coding (6 - nilai).
     *
     * @param  Collection<int, JawabanKab>  $jawabanDimensi
     */
    private function hitungMinMaxLikert(Collection $jawabanDimensi, int $jumlahButir): float
    {
        if ($jawabanDimensi->isEmpty() || $jumlahButir <= 0) {
            return 0.0;
        }

        $totalEfektif = 0;
        foreach ($jawabanDimensi as $j) {
            $p = $j->pertanyaanKab;
            $nilai = (int) $j->nilai_likert;
            $totalEfektif += ($p && $p->skor_terbalik) ? (6 - $nilai) : $nilai;
        }

        $terjawab = $jawabanDimensi->count();
        $pengurangMin = min($jumlahButir, $terjawab);

        return max(0.0, round((($totalEfektif - $pengurangMin) / max($jumlahButir * 4, 1)) * 100, 2));
    }

    /**
     * Hitung ringkasan analitik lengkap satu mahasiswa (Pre-Test, Post-Test, Retensi, Simulasi, Gap, SUS).
     *
     * @return array<string, mixed>
     */
    public function ringkasanMahasiswa(User $mahasiswa, ?int $targetPertanyaan = null, ?int $targetSkenario = null): array
    {
        $distribusi = $this->distribusiButirAktif();
        $targetSoal = $targetPertanyaan ?? $distribusi['total'];
        $targetSim = $targetSkenario ?? $this->totalSkenarioAktif();

        $jawaban = $mahasiswa->relationLoaded('jawabanKab')
            ? $mahasiswa->jawabanKab
            : $mahasiswa->jawabanKab()->with('pertanyaanKab')->get();

        $riwayat = $mahasiswa->relationLoaded('riwayatSimulasi')
            ? $mahasiswa->riwayatSimulasi
            : $mahasiswa->riwayatSimulasi()->with('opsiSimulasi.skenarioSimulasi')->get();

        $evaluasiSus = $mahasiswa->relationLoaded('evaluasiSus')
            ? $mahasiswa->evaluasiSus
            : $mahasiswa->evaluasiSus;

        $preTest = $this->hitungIndeksKab($jawaban, 'pre_test', $targetSoal);
        $postTest = $this->hitungIndeksKab($jawaban, 'post_test', $targetSoal);
        $retensi = $this->hitungIndeksKab($jawaban, 'retensi', $targetSoal);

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
            && ($targetSim > 0 && $jumlahSimulasi >= $targetSim)
            && $postTest['lengkap']
            && $evaluasiSus !== null;

        return [
            'pre_test' => $preTest,
            'post_test' => $postTest,
            'retensi' => $retensi,
            'jumlah_simulasi' => $jumlahSimulasi,
            'target_skenario' => $targetSim,
            'rata_simulasi' => $rataSimulasi,
            'knowing_doing_gap' => $knowingDoingGap,
            'skor_sus' => $skorSus,
            'kategori_sus' => $kategoriSus,
            'selesai_semua' => $selesaiLimaTahap,
        ];
    }
}
