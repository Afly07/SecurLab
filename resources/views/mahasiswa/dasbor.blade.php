@extends('layouts.mahasiswa', ['judulHalaman' => 'Dasbor Mahasiswa'])

@section('konten')
@php
    $sudahPre = $ringkasan['pre_test']['lengkap'];
    $semuaSimulasi = $totalSkenario > 0 && $ringkasan['jumlah_simulasi'] >= $totalSkenario;
    $sudahPost = $ringkasan['post_test']['lengkap'];
    $sudahSus = $ringkasan['skor_sus'] !== null;

    if (! $sudahPre) {
        $aksiBerikutnya = ['label' => 'MULAI TAHAP 1: PRE-TEST KAB', 'url' => route('mahasiswa.kab.tampil', 'pre_test')];
    } elseif (! $semuaSimulasi) {
        $aksiBerikutnya = ['label' => 'LANJUTKAN MODUL & ARENA SIMULASI', 'url' => route('mahasiswa.simulasi.index')];
    } elseif (! $sudahPost) {
        $aksiBerikutnya = ['label' => 'MULAI TAHAP 4: POST-TEST KAB', 'url' => route('mahasiswa.kab.tampil', 'post_test')];
    } elseif (! $sudahSus) {
        $aksiBerikutnya = ['label' => 'ISI TAHAP 5: EVALUASI SUS', 'url' => route('mahasiswa.evaluasi-sus.index')];
    } else {
        $aksiBerikutnya = ['label' => 'LIHAT RINGKASAN RAPOR AKHIR', 'url' => route('mahasiswa.evaluasi-sus.index')];
    }
@endphp

<!-- Header Sambutan -->
<div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8 shadow-lg shadow-cyan-500/10">
    <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
        <div>
            <span class="font-mono text-xs tracking-wider text-cyan-400">// PORTAL TERPANDU MAHASISWA</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">
                Halo, {{ $mahasiswa->nama }}
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                NIM <span class="font-mono text-slate-200">{{ $mahasiswa->nim }}</span> &bull; Angkatan <span class="font-mono text-slate-200">{{ $mahasiswa->angkatan }}</span>
            </p>
        </div>

        <a href="{{ $aksiBerikutnya['url'] }}"
           class="inline-flex items-center justify-center rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/25 hover:bg-cyan-400 transition">
            {{ $aksiBerikutnya['label'] }} →
        </a>
    </div>

    <!-- Ringkasan Cepat -->
    <div class="mt-6 grid gap-4 sm:grid-cols-4">
        <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-4">
            <p class="font-mono text-[11px] text-slate-400">INDEKS PRE-TEST KAB</p>
            <p class="mt-1 font-mono text-2xl font-bold text-cyan-400">
                {{ $sudahPre ? number_format($ringkasan['pre_test']['rata_rata'], 1) : '—' }}
            </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-4">
            <p class="font-mono text-[11px] text-slate-400">PROGRES SIMULASI 2D</p>
            <p class="mt-1 font-mono text-2xl font-bold text-slate-100">
                {{ $ringkasan['jumlah_simulasi'] }}<span class="text-sm text-slate-500">/{{ $totalSkenario }}</span>
            </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-4">
            <p class="font-mono text-[11px] text-slate-400">RATA-RATA SKOR SIMULASI</p>
            <p class="mt-1 font-mono text-2xl font-bold text-emerald-400">
                {{ $ringkasan['rata_simulasi'] !== null ? number_format($ringkasan['rata_simulasi'], 1) : '—' }}
            </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-4">
            <p class="font-mono text-[11px] text-slate-400">SKOR EVALUASI SUS</p>
            <p class="mt-1 font-mono text-2xl font-bold text-cyan-300">
                {{ $sudahSus ? number_format($ringkasan['skor_sus'], 1) : '—' }}
            </p>
        </div>
    </div>
</div>

<!-- Peta Sekuensial 5 Tahap -->
<div class="mt-8">
    <h2 class="font-mono text-base font-bold tracking-wider text-slate-200">PETA TAHAPAN PEMBELAJARAN (SEKUENSIAL)</h2>
    <p class="mt-1 text-xs text-slate-400">Setiap tahap terbuka secara berurutan untuk memastikan pengukuran kesadaran keamanan informasi yang akurat.</p>

    @php
        $kartuTahap = [
            [
                'nomor' => 'TAHAP 01',
                'judul' => 'Pre-Test Kesadaran KAB',
                'deskripsi' => "Jawab {$totalPertanyaan} butir pernyataan skala Likert (1–5) untuk memetakan tingkat Pengetahuan, Sikap, dan Perilaku awal Anda.",
                'terbuka' => true,
                'selesai' => $sudahPre,
                'url' => route('mahasiswa.kab.tampil', 'pre_test'),
                'teks_tombol' => $sudahPre ? 'Lihat Jawaban Pre-Test' : 'Kerjakan Pre-Test',
            ],
            [
                'nomor' => 'TAHAP 02',
                'judul' => 'Modul Edukasi Micro-Learning',
                'deskripsi' => "Pelajari {$totalModul} modul ringkas (3–5 menit) seputar Kata Sandi & 2FA, Deteksi Phishing, serta Privasi Data Digital.",
                'terbuka' => $sudahPre,
                'selesai' => $sudahPre && $semuaSimulasi,
                'url' => route('mahasiswa.modul.index'),
                'teks_tombol' => 'Buka Katalog Modul',
            ],
            [
                'nomor' => 'TAHAP 03',
                'judul' => 'Arena Simulasi 2D Interaktif',
                'deskripsi' => "Uji pengambilan keputusan Anda pada {$totalSkenario} skenario kasus nyata kampus (1x percobaan per skenario). Progres saat ini: {$ringkasan['jumlah_simulasi']}/{$totalSkenario}.",
                'terbuka' => $sudahPre,
                'selesai' => $semuaSimulasi,
                'url' => route('mahasiswa.simulasi.index'),
                'teks_tombol' => $semuaSimulasi ? 'Tinjau Hasil Simulasi' : 'Masuk Arena Simulasi',
            ],
            [
                'nomor' => 'TAHAP 04',
                'judul' => 'Post-Test Kesadaran KAB',
                'deskripsi' => 'Terbuka otomatis setelah seluruh skenario simulasi selesai dikerjakan untuk mengukur peningkatan kesadaran Anda.',
                'terbuka' => $semuaSimulasi,
                'selesai' => $sudahPost,
                'url' => route('mahasiswa.kab.tampil', 'post_test'),
                'teks_tombol' => $sudahPost ? 'Lihat Jawaban Post-Test' : 'Kerjakan Post-Test',
            ],
            [
                'nomor' => 'TAHAP 05',
                'judul' => 'Evaluasi Kegunaan Sistem (SUS) & Rapor',
                'deskripsi' => 'Berikan penilaian pengalaman penggunaan sistem (10 butir SUS) dan lihat perbandingan skor akhir Anda.',
                'terbuka' => $sudahPost,
                'selesai' => $sudahSus,
                'url' => route('mahasiswa.evaluasi-sus.index'),
                'teks_tombol' => $sudahSus ? 'Buka Rapor Sesi Akhir' : 'Isi Evaluasi SUS',
            ],
        ];
    @endphp

    <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($kartuTahap as $kartu)
            <div class="flex flex-col justify-between rounded-2xl border p-6 transition {{ $kartu['selesai'] ? 'border-emerald-500/40 bg-slate-900/90' : ($kartu['terbuka'] ? 'border-cyan-500/35 bg-slate-900/90' : 'border-slate-800 bg-slate-950/60 opacity-70') }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-bold tracking-wider {{ $kartu['selesai'] ? 'text-emerald-400' : ($kartu['terbuka'] ? 'text-cyan-400' : 'text-slate-500') }}">
                            {{ $kartu['nomor'] }}
                        </span>

                        @if ($kartu['selesai'])
                            <span class="rounded-full border border-emerald-500/40 bg-emerald-500/10 px-2.5 py-0.5 font-mono text-[10px] text-emerald-300">
                                SELESAI ✓
                            </span>
                        @elseif ($kartu['terbuka'])
                            <span class="rounded-full border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-0.5 font-mono text-[10px] text-cyan-300">
                                TERBUKA
                            </span>
                        @else
                            <span class="rounded-full border border-slate-700 bg-slate-800/80 px-2.5 py-0.5 font-mono text-[10px] text-slate-400">
                                TERKUNCI
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-3 font-mono text-base font-bold text-slate-100">{{ $kartu['judul'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $kartu['deskripsi'] }}</p>
                </div>

                <div class="mt-6">
                    @if ($kartu['terbuka'])
                        <a href="{{ $kartu['url'] }}"
                           class="inline-flex w-full items-center justify-center rounded-xl px-4 py-2.5 font-mono text-xs font-bold tracking-wider transition {{ $kartu['selesai'] ? 'border border-emerald-500/40 bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20' : 'bg-cyan-500 text-slate-950 hover:bg-cyan-400 shadow-md shadow-cyan-500/20' }}">
                            {{ $kartu['teks_tombol'] }} →
                        </a>
                    @else
                        <span class="inline-flex w-full items-center justify-center rounded-xl border border-slate-800 bg-slate-900 px-4 py-2.5 font-mono text-xs text-slate-500">
                            SELESAIKAN TAHAP SEBELUMNYA
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
