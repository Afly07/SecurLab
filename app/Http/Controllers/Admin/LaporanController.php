<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use App\Services\KalkulatorRisetService;
use App\Services\PdfLaporanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Tampilkan tabel rekapitulasi laporan penelitian terpseudonimisasi sesuai UU PDP No. 27/2022 (R01..Rn).
     */
    public function index(Request $request, KalkulatorRisetService $kalkulator): View
    {
        [$barisLaporan, $ringkasanKolektif, $filter] = $this->susunDataLaporan($request, $kalkulator);

        $daftarAngkatan = User::query()
            ->where('peran', 'mahasiswa')
            ->whereNotNull('angkatan')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

        $undanganRetensiAktif = (bool) Cache::get('securlab_undangan_retensi_aktif', false);

        return view('admin.laporan.index', compact(
            'barisLaporan',
            'ringkasanKolektif',
            'daftarAngkatan',
            'filter',
            'undanganRetensiAktif'
        ));
    }

    /**
     * Aktifkan atau nonaktifkan banner undangan Post-Test Retensi pada Dasbor Mahasiswa (FR-06).
     */
    public function toggleRetensi(): RedirectResponse
    {
        $statusBaru = ! (bool) Cache::get('securlab_undangan_retensi_aktif', false);
        Cache::forever('securlab_undangan_retensi_aktif', $statusBaru);

        $pesan = $statusBaru
            ? 'Banner undangan Post-Test Retensi (1–2 Minggu) telah DIAKTIFKAN pada Dasbor Mahasiswa yang sudah tuntas.'
            : 'Banner undangan Post-Test Retensi dikembalikan ke mode otomatis (>= 7 hari pasca-sesi).';

        return redirect()
            ->route('admin.laporan.index')
            ->with('berhasil', $pesan);
    }

    /**
     * Ekspor laporan terpseudonimisasi (R01..Rn, bebas nama/NIM/email) dalam format CSV atau PDF.
     */
    public function ekspor(
        Request $request,
        string $format,
        KalkulatorRisetService $kalkulator,
        PdfLaporanService $pdfService
    ): StreamedResponse|Response {
        [$barisLaporan, $ringkasanKolektif] = $this->susunDataLaporan($request, $kalkulator);
        $tanggal = now()->format('Ymd-His');

        if ($format === 'csv') {
            $namaBerkas = "laporan-securlab-uupdp-{$tanggal}.csv";

            return response()->streamDownload(function () use ($barisLaporan): void {
                $keluaran = fopen('php://output', 'w');
                if ($keluaran === false) {
                    return;
                }

                // UTF-8 BOM agar terbaca rapi di Excel
                fwrite($keluaran, "\xEF\xBB\xBF");

                fputcsv($keluaran, [
                    'Kode_Responden',
                    'Angkatan',
                    'Jenis_Kelamin',
                    'Pernah_Prasurvei',
                    'Sudah_MK_Keamanan',
                    'Pre_Knowledge',
                    'Pre_Attitude',
                    'Pre_Behavior',
                    'Pre_Rata_Rata',
                    'Rata_Skor_Simulasi',
                    'Komparasi_Gap_BPre_Simulasi',
                    'Post_Knowledge',
                    'Post_Attitude',
                    'Post_Behavior',
                    'Post_Rata_Rata',
                    'Retensi_Knowledge',
                    'Retensi_Attitude',
                    'Retensi_Behavior',
                    'Retensi_Rata_Rata',
                    'Skor_SUS',
                    'Kategori_SUS',
                    'Status_Selesai_5_Tahap',
                ]);

                foreach ($barisLaporan as $baris) {
                    fputcsv($keluaran, [
                        $baris['kode_responden'],
                        $baris['angkatan'] ?? '-',
                        $baris['jenis_kelamin'] ?? '-',
                        $baris['pernah_prasurvei'] ? 'Ya' : 'Tidak',
                        $baris['sudah_mk_keamanan'] ? 'Ya' : 'Tidak',
                        $baris['pre_k'] ?? '-',
                        $baris['pre_a'] ?? '-',
                        $baris['pre_b'] ?? '-',
                        $baris['pre_rata'] ?? '-',
                        $baris['rata_simulasi'] ?? '-',
                        $baris['knowing_doing_gap'] ?? '-',
                        $baris['post_k'] ?? '-',
                        $baris['post_a'] ?? '-',
                        $baris['post_b'] ?? '-',
                        $baris['post_rata'] ?? '-',
                        $baris['retensi_k'] ?? '-',
                        $baris['retensi_a'] ?? '-',
                        $baris['retensi_b'] ?? '-',
                        $baris['retensi_rata'] ?? '-',
                        $baris['skor_sus'] ?? '-',
                        $baris['kategori_sus'] ?? '-',
                        $baris['selesai_semua'] ? 'Selesai' : 'Belum Selesai',
                    ]);
                }

                fclose($keluaran);
            }, $namaBerkas, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $kontenPdf = $pdfService->buatDokumenPdf($barisLaporan, $ringkasanKolektif);
        $namaPdf = "laporan-securlab-uupdp-{$tanggal}.pdf";

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$namaPdf.'"',
        ]);
    }

    /**
     * Susun data analitik terpseudonimisasi R01..Rn TANPA menyertakan nama, NIM, atau email individu (UU PDP No. 27/2022).
     *
     * @return array{0: list<array<string, mixed>>, 1: array<string, mixed>, 2: array<string, string>}
     */
    private function susunDataLaporan(Request $request, KalkulatorRisetService $kalkulator): array
    {
        $filter = [
            'angkatan' => trim($request->string('angkatan')->toString()),
            'status_selesai' => trim($request->string('status_selesai')->toString()),
            'pernah_prasurvei' => trim($request->string('pernah_prasurvei')->toString()),
            'sudah_mk_keamanan' => trim($request->string('sudah_mk_keamanan')->toString()),
        ];

        $totalPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->count();
        $totalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();

        $kueriMahasiswa = User::query()
            ->with(['jawabanKab.pertanyaanKab', 'riwayatSimulasi.opsiSimulasi', 'evaluasiSus'])
            ->where('peran', 'mahasiswa')
            ->when($filter['angkatan'] !== '', fn ($q) => $q->where('angkatan', (int) $filter['angkatan']))
            ->when($filter['pernah_prasurvei'] !== '', fn ($q) => $q->where('pernah_prasurvei', $filter['pernah_prasurvei'] === '1'))
            ->when($filter['sudah_mk_keamanan'] !== '', fn ($q) => $q->where('sudah_mk_keamanan', $filter['sudah_mk_keamanan'] === '1'))
            ->orderBy('id')
            ->get();

        $barisLaporan = [];
        $nomorUrut = 1;

        foreach ($kueriMahasiswa as $mhs) {
            $hitung = $kalkulator->ringkasanMahasiswa($mhs, $totalPertanyaan, $totalSkenario);

            if ($filter['status_selesai'] === 'selesai' && ! $hitung['selesai_semua']) {
                continue;
            }
            if ($filter['status_selesai'] === 'belum' && $hitung['selesai_semua']) {
                continue;
            }

            $kodeAnonim = 'R'.str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT);
            $nomorUrut++;

            $barisLaporan[] = [
                'kode_responden' => $kodeAnonim,
                'angkatan' => $mhs->angkatan,
                'jenis_kelamin' => $mhs->jenis_kelamin,
                'pernah_prasurvei' => (bool) $mhs->pernah_prasurvei,
                'sudah_mk_keamanan' => (bool) $mhs->sudah_mk_keamanan,
                'pre_k' => $hitung['pre_test']['lengkap'] ? $hitung['pre_test']['knowledge'] : null,
                'pre_a' => $hitung['pre_test']['lengkap'] ? $hitung['pre_test']['attitude'] : null,
                'pre_b' => $hitung['pre_test']['lengkap'] ? $hitung['pre_test']['behavior'] : null,
                'pre_rata' => $hitung['pre_test']['lengkap'] ? $hitung['pre_test']['rata_rata'] : null,
                'rata_simulasi' => $hitung['rata_simulasi'],
                'knowing_doing_gap' => $hitung['knowing_doing_gap'],
                'post_k' => $hitung['post_test']['lengkap'] ? $hitung['post_test']['knowledge'] : null,
                'post_a' => $hitung['post_test']['lengkap'] ? $hitung['post_test']['attitude'] : null,
                'post_b' => $hitung['post_test']['lengkap'] ? $hitung['post_test']['behavior'] : null,
                'post_rata' => $hitung['post_test']['lengkap'] ? $hitung['post_test']['rata_rata'] : null,
                'retensi_k' => $hitung['retensi']['lengkap'] ? $hitung['retensi']['knowledge'] : null,
                'retensi_a' => $hitung['retensi']['lengkap'] ? $hitung['retensi']['attitude'] : null,
                'retensi_b' => $hitung['retensi']['lengkap'] ? $hitung['retensi']['behavior'] : null,
                'retensi_rata' => $hitung['retensi']['lengkap'] ? $hitung['retensi']['rata_rata'] : null,
                'skor_sus' => $hitung['skor_sus'],
                'kategori_sus' => $hitung['kategori_sus'],
                'selesai_semua' => $hitung['selesai_semua'],
            ];
        }

        $koleksi = collect($barisLaporan);
        $koleksiSimulasi = $koleksi->whereNotNull('rata_simulasi');
        $koleksiGap = $koleksi->whereNotNull('knowing_doing_gap');
        $koleksiRetensi = $koleksi->whereNotNull('retensi_rata');
        $koleksiSus = $koleksi->whereNotNull('skor_sus');

        $ringkasanKolektif = [
            'total_responden' => $koleksi->count(),
            'selesai_semua' => $koleksi->where('selesai_semua', true)->count(),
            'selesai_retensi' => $koleksiRetensi->count(),
            'rata_simulasi' => $koleksiSimulasi->isNotEmpty() ? round((float) $koleksiSimulasi->avg('rata_simulasi'), 2) : null,
            'rata_gap' => $koleksiGap->isNotEmpty() ? round((float) $koleksiGap->avg('knowing_doing_gap'), 2) : null,
            'rata_retensi' => $koleksiRetensi->isNotEmpty() ? round((float) $koleksiRetensi->avg('retensi_rata'), 2) : null,
            'rata_sus' => $koleksiSus->isNotEmpty() ? round((float) $koleksiSus->avg('skor_sus'), 2) : null,
        ];

        return [$barisLaporan, $ringkasanKolektif, $filter];
    }
}
