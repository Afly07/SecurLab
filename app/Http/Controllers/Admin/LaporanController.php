<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use App\Services\KalkulatorRisetService;
use App\Services\PdfLaporanService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Tampilkan tabel rekapitulasi laporan penelitian (KAB, Simulasi, Knowing-Doing Gap, SUS).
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

        return view('admin.laporan.index', compact(
            'barisLaporan',
            'ringkasanKolektif',
            'daftarAngkatan',
            'filter'
        ));
    }

    /**
     * Ekspor laporan teranonimisasi (R01..Rn) dalam format CSV atau PDF.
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
            $namaBerkas = "laporan-securlab-anonim-{$tanggal}.csv";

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
                    'Pre_Knowledge',
                    'Pre_Attitude',
                    'Pre_Behavior',
                    'Pre_Rata_Rata',
                    'Rata_Skor_Simulasi',
                    'Knowing_Doing_Gap',
                    'Post_Knowledge',
                    'Post_Attitude',
                    'Post_Behavior',
                    'Post_Rata_Rata',
                    'Skor_SUS',
                    'Kategori_SUS',
                    'Status_Selesai_5_Tahap',
                ]);

                foreach ($barisLaporan as $baris) {
                    fputcsv($keluaran, [
                        $baris['kode_responden'],
                        $baris['angkatan'] ?? '-',
                        $baris['jenis_kelamin'] ?? '-',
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
        $namaPdf = "laporan-securlab-anonim-{$tanggal}.pdf";

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$namaPdf.'"',
        ]);
    }

    /**
     * Susun data analitik dan berikan kode anonim berurutan R01, R02, ..., Rn.
     *
     * @return array{0: list<array<string, mixed>>, 1: array<string, mixed>, 2: array<string, string>}
     */
    private function susunDataLaporan(Request $request, KalkulatorRisetService $kalkulator): array
    {
        $filter = [
            'angkatan' => trim($request->string('angkatan')->toString()),
            'status_selesai' => trim($request->string('status_selesai')->toString()),
            'nim' => trim($request->string('nim')->toString()),
        ];

        $totalPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->count();
        $totalSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();

        $kueriMahasiswa = User::query()
            ->with(['jawabanKab.pertanyaanKab', 'riwayatSimulasi.opsiSimulasi', 'evaluasiSus'])
            ->where('peran', 'mahasiswa')
            ->when($filter['angkatan'] !== '', fn ($q) => $q->where('angkatan', (int) $filter['angkatan']))
            ->when($filter['nim'] !== '', fn ($q) => $q->where('nim', 'like', '%'.$filter['nim'].'%'))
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
                'nama' => $mhs->nama,
                'nim' => $mhs->nim,
                'angkatan' => $mhs->angkatan,
                'jenis_kelamin' => $mhs->jenis_kelamin,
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
                'skor_sus' => $hitung['skor_sus'],
                'kategori_sus' => $hitung['kategori_sus'],
                'selesai_semua' => $hitung['selesai_semua'],
            ];
        }

        $koleksi = collect($barisLaporan);
        $koleksiSimulasi = $koleksi->whereNotNull('rata_simulasi');
        $koleksiGap = $koleksi->whereNotNull('knowing_doing_gap');
        $koleksiSus = $koleksi->whereNotNull('skor_sus');

        $ringkasanKolektif = [
            'total_responden' => $koleksi->count(),
            'selesai_semua' => $koleksi->where('selesai_semua', true)->count(),
            'rata_simulasi' => $koleksiSimulasi->isNotEmpty() ? round((float) $koleksiSimulasi->avg('rata_simulasi'), 2) : null,
            'rata_gap' => $koleksiGap->isNotEmpty() ? round((float) $koleksiGap->avg('knowing_doing_gap'), 2) : null,
            'rata_sus' => $koleksiSus->isNotEmpty() ? round((float) $koleksiSus->avg('skor_sus'), 2) : null,
        ];

        return [$barisLaporan, $ringkasanKolektif, $filter];
    }
}
