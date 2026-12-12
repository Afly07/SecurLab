<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JawabanKab;
use App\Models\PertanyaanKab;
use App\Services\KalkulatorRisetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KuesionerKabController extends Controller
{
    /**
     * Tampilkan formulir adaptif (Benar/Salah untuk K1–K5 & Likert 1–5 untuk A1–B5) pada Pre-Test, Post-Test, atau Retensi.
     */
    public function show(Request $request, string $tahap, KalkulatorRisetService $kalkulator): View
    {
        $mahasiswa = $request->user();

        $daftarPertanyaan = PertanyaanKab::query()
            ->with('kategoriAncaman')
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();

        $jawabanTersimpan = JawabanKab::query()
            ->with('pertanyaanKab')
            ->where('user_id', $mahasiswa->id)
            ->where('tahap', $tahap)
            ->get();

        $petaJawaban = $jawabanTersimpan->pluck('nilai_likert', 'pertanyaan_kab_id');
        $sudahSelesai = $daftarPertanyaan->isNotEmpty() && $petaJawaban->count() >= $daftarPertanyaan->count();

        $indeksTahap = $sudahSelesai
            ? $kalkulator->hitungIndeksKab($jawabanTersimpan, $tahap, $daftarPertanyaan->count())
            : null;

        $labelTahap = match ($tahap) {
            'pre_test' => 'Tahap 1 — Pre-Test KAB',
            'post_test' => 'Tahap 4 — Post-Test KAB',
            'retensi' => 'Tahap Retensi — Post-Test Tertunda (1–2 Minggu)',
            default => 'Kuesioner KAB',
        };

        return view('mahasiswa.kab.form', compact(
            'tahap',
            'labelTahap',
            'daftarPertanyaan',
            'petaJawaban',
            'sudahSelesai',
            'indeksTahap'
        ));
    }

    /**
     * Simpan jawaban 15 butir KAB (0/1 untuk objektif_bs dan 1–5 untuk likert_5) pada Pre-Test, Post-Test, atau Retensi.
     */
    public function store(Request $request, string $tahap): RedirectResponse
    {
        $mahasiswa = $request->user();

        if ($tahap === 'post_test' && ! $mahasiswa->sudahSelesaiSemuaSimulasi()) {
            return redirect()
                ->route('mahasiswa.simulasi.index')
                ->with('peringatan', 'Post-Test KAB hanya dapat diisi setelah seluruh skenario simulasi diselesaikan.');
        }

        if ($tahap === 'retensi' && ! $mahasiswa->sudahEvaluasiSus()) {
            return redirect()
                ->route('mahasiswa.evaluasi-sus.index')
                ->with('peringatan', 'Post-Test Retensi hanya dapat diisi setelah Evaluasi SUS selesai.');
        }

        $daftarPertanyaan = PertanyaanKab::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();

        if ($daftarPertanyaan->isEmpty()) {
            return back()->with('peringatan', 'Belum ada butir pertanyaan KAB aktif.');
        }

        $sudahIsi = JawabanKab::query()
            ->where('user_id', $mahasiswa->id)
            ->where('tahap', $tahap)
            ->whereIn('pertanyaan_kab_id', $daftarPertanyaan->pluck('id'))
            ->count() >= $daftarPertanyaan->count();

        if ($sudahIsi) {
            return redirect()
                ->route('mahasiswa.kab.tampil', $tahap)
                ->with('peringatan', 'Kuesioner pada tahap ini sudah tersimpan sebelumnya dan bersifat satu kali pengisian.');
        }

        $aturan = [
            'jawaban' => ['required', 'array'],
        ];
        $pesan = [
            'jawaban.required' => 'Seluruh butir pernyataan wajib dijawab.',
        ];

        foreach ($daftarPertanyaan as $butir) {
            $kunci = 'jawaban.'.$butir->id;
            if ($butir->tipe_jawaban === 'objektif_bs') {
                $aturan[$kunci] = ['required', 'integer', 'in:0,1'];
                $pesan[$kunci.'.required'] = "Butir {$butir->kode_butir} wajib dipilih antara BENAR atau SALAH.";
                $pesan[$kunci.'.in'] = "Jawaban pada butir objektif {$butir->kode_butir} harus bernilai BENAR atau SALAH.";
            } else {
                $aturan[$kunci] = ['required', 'integer', 'between:1,5'];
                $pesan[$kunci.'.required'] = "Butir {$butir->kode_butir} wajib dipilih pada skala 1 sampai 5.";
                $pesan[$kunci.'.between'] = "Nilai skala pada butir {$butir->kode_butir} harus bernilai antara 1 sampai 5.";
            }
        }

        $tervalidasi = $request->validate($aturan, $pesan);
        $waktuSekarang = now();

        DB::transaction(function () use ($daftarPertanyaan, $tervalidasi, $mahasiswa, $tahap, $waktuSekarang): void {
            foreach ($daftarPertanyaan as $butir) {
                JawabanKab::query()->updateOrCreate(
                    [
                        'user_id' => $mahasiswa->id,
                        'pertanyaan_kab_id' => $butir->id,
                        'tahap' => $tahap,
                    ],
                    [
                        'nilai_likert' => (int) $tervalidasi['jawaban'][$butir->id],
                        'waktu_isi' => $waktuSekarang,
                    ]
                );
            }
        });

        if ($tahap === 'pre_test') {
            return redirect()
                ->route('mahasiswa.modul.index')
                ->with('berhasil', 'Pre-Test KAB berhasil disimpan! Tahap 2 (Modul Edukasi) dan Tahap 3 (Arena Simulasi 2D) kini telah terbuka.');
        }

        if ($tahap === 'retensi') {
            return redirect()
                ->route('mahasiswa.evaluasi-sus.index')
                ->with('berhasil', 'Post-Test Retensi KAB berhasil disimpan! Terima kasih atas kontribusi longitudinal Anda.');
        }

        return redirect()
            ->route('mahasiswa.evaluasi-sus.index')
            ->with('berhasil', 'Post-Test KAB berhasil disimpan! Silakan lengkapi Tahap 5 (Evaluasi SUS) untuk melihat ringkasan akhir Anda.');
    }
}
