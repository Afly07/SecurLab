@extends('layouts.mahasiswa', ['judulHalaman' => 'Dasbor Mahasiswa'])

@section('konten')
@php
    $sudahPre = $ringkasan['pre_test']['lengkap'];
    $semuaSimulasi = $totalSkenario > 0 && $ringkasan['jumlah_simulasi'] >= $totalSkenario;
    $sudahPost = $ringkasan['post_test']['lengkap'];
    $sudahSus = $ringkasan['skor_sus'] !== null;

    // Tentukan tepat 1 tahap aktif utama agar hanya ada 1 CTA kuning di layar
    if (! $sudahPre) {
        $tahapAktifIndex = 1;
    } elseif (! $semuaSimulasi) {
        $tahapAktifIndex = $ringkasan['jumlah_simulasi'] === 0 ? 2 : 3;
    } elseif (! $sudahPost) {
        $tahapAktifIndex = 4;
    } elseif (! $sudahSus) {
        $tahapAktifIndex = 5;
    } else {
        $tahapAktifIndex = 5;
    }
@endphp

<div class="space-y-8">
    @if (!empty($tampilkanUndanganRetensi))
        <!-- Banner Undangan Post-Test Retensi (1-2 Minggu Pasca-Sesi) -->
        <section class="cp-panel rounded-sm border-l-[3px] border-l-[#00F0FF] p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                        // PENGUKURAN LONGITUDINAL (1–2 MINGGU PASCA-SESI)
                    </span>
                    <h2 class="mt-1 font-hud text-2xl font-bold text-[#F3F4F6]">
                        {{ $ringkasan['retensi']['lengkap'] ? 'POST-TEST RETENSI TELAH TERSIMPAN' : 'UNDANGAN PENGISIAN POST-TEST RETENSI KAB' }}
                    </h2>
                    <p class="mt-1 text-xs leading-relaxed text-[#9CA3B8]">
                        {{ $ringkasan['retensi']['lengkap']
                            ? 'Terima kasih! Data retensi kesadaran keamanan informasi Anda telah terekam sebesar ' . number_format($ringkasan['retensi']['rata_rata'], 1) . '%.'
                            : 'Anda diundang mengisi kembali 15 butir instrumen KAB untuk mengukur daya tahan (retensi) pengetahuan, sikap, dan perilaku keamanan informasi.' }}
                    </p>
                </div>
                <a href="{{ route('mahasiswa.kab.tampil', 'retensi') }}"
                   class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-5 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-[#00F0FF] hover:bg-[#00F0FF]/20 transition">
                    {{ $ringkasan['retensi']['lengkap'] ? 'TINJAU HASIL RETENSI →' : 'ISI POST-TEST RETENSI →' }}
                </a>
            </div>
        </section>
    @endif

    <!-- Header Identitas + Tactical Telemetry Strip (Tanpa Card-in-Card) -->
    <section class="cp-panel rounded-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 p-6 sm:flex-row sm:items-center">
            <div>
                <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// TELEMETRI PARTISIPAN</span>
                <h1 class="mt-1 font-hud text-3xl font-bold tracking-tight text-[#F3F4F6]">
                    {{ $mahasiswa->nama }}
                </h1>
                <p class="mt-0.5 font-mono text-xs tabular-nums text-[#9CA3B8]">
                    NIM {{ $mahasiswa->nim }} &bull; ANGKATAN {{ $mahasiswa->angkatan }}
                </p>
            </div>
            <div>
                <span class="inline-flex items-center gap-2 rounded-sm border px-3 py-1.5 font-mono text-xs font-bold uppercase tracking-wider {{ $sudahSus ? 'border-[#00E599]/50 bg-[#00E599]/10 text-[#00E599]' : 'border-[#00F0FF]/40 bg-[#191C2A] text-[#00F0FF]' }}">
                    {{ $sudahSus ? '✓ MISI 5 TAHAP TUNTAS' : '● TAHAP AKTIF: 0' . $tahapAktifIndex }}
                </span>
            </div>
        </div>

        <!-- Tactical Telemetry Strip 4 Kolom dengan divide-white/10 & tabular-nums -->
        <div class="grid grid-cols-2 divide-y divide-white/10 sm:grid-cols-4 sm:divide-y-0 sm:divide-x">
            <div class="p-5">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Indeks Pre-Test</p>
                <p class="mt-1.5 font-mono text-2xl font-bold tabular-nums text-[#00F0FF]">
                    {{ $sudahPre ? number_format($ringkasan['pre_test']['rata_rata'], 1) : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Progres Simulasi</p>
                <p class="mt-1.5 font-mono text-2xl font-bold tabular-nums text-[#F3F4F6]">
                    {{ $ringkasan['jumlah_simulasi'] }}<span class="text-sm text-[#9CA3B8]"> / {{ $totalSkenario }}</span>
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Rata Skor Simulasi</p>
                <p class="mt-1.5 font-mono text-2xl font-bold tabular-nums text-[#00E599]">
                    {{ $ringkasan['rata_simulasi'] !== null ? number_format($ringkasan['rata_simulasi'], 1) : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Skor Evaluasi SUS</p>
                <p class="mt-1.5 font-mono text-2xl font-bold tabular-nums text-[#FCEE0A]">
                    {{ $sudahSus ? number_format($ringkasan['skor_sus'], 1) : '—' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Fokus 1 Aksi Utama pada Peta 5 Tahap -->
    <section>
        <div class="mb-4">
            <h2 class="font-hud text-2xl font-bold tracking-tight text-[#F3F4F6]">PROTOKOL 5 TAHAP PEMBELAJARAN</h2>
            <p class="text-xs text-[#9CA3B8]">Tahapan dibuka secara berurutan untuk menjaga validitas pengukuran KAB dan Knowing–Doing Gap.</p>
        </div>

        @php
            $daftarTahap = [
                [
                    'idx' => 1,
                    'nomor' => '01',
                    'judul' => 'Pre-Test Kesadaran KAB',
                    'deskripsi' => "Jawab {$totalPertanyaan} butir pernyataan skala Likert (1–5) untuk memetakan Pengetahuan, Sikap, dan Perilaku awal Anda.",
                    'terbuka' => true,
                    'selesai' => $sudahPre,
                    'syarat' => 'Terbuka sejak awal pendaftaran',
                    'url' => route('mahasiswa.kab.tampil', 'pre_test'),
                    'cta_utama' => 'MULAI PRE-TEST KAB →',
                    'cta_sekunder' => 'Tinjau Jawaban Pre-Test',
                ],
                [
                    'idx' => 2,
                    'nomor' => '02',
                    'judul' => 'Modul Pembelajaran Berbasis Riset',
                    'deskripsi' => "Pelajari {$totalModul} modul ringkas berbasis studi kasus SIMAK/Silayar, riset empiris, serta latihan Micro-Check.",
                    'terbuka' => $sudahPre,
                    'selesai' => $sudahPre && $ringkasan['jumlah_simulasi'] > 0,
                    'syarat' => 'Syarat buka: Selesaikan Tahap 01 (Pre-Test KAB)',
                    'url' => route('mahasiswa.modul.index'),
                    'cta_utama' => 'PELAJARI MODUL RISET →',
                    'cta_sekunder' => 'Buka Katalog Modul',
                ],
                [
                    'idx' => 3,
                    'nomor' => '03',
                    'judul' => 'Arena Simulasi 2D Interaktif',
                    'deskripsi' => "Analisis {$totalSkenario} skenario serangan siber kampus dengan URL Inspector, Crack-Time Analyzer, dan Privacy Simulator ({$ringkasan['jumlah_simulasi']}/{$totalSkenario} selesai).",
                    'terbuka' => $sudahPre,
                    'selesai' => $semuaSimulasi,
                    'syarat' => 'Syarat buka: Selesaikan Tahap 01 (Pre-Test KAB)',
                    'url' => route('mahasiswa.simulasi.index'),
                    'cta_utama' => 'LANJUTKAN ARENA SIMULASI →',
                    'cta_sekunder' => 'Masuk Arena Simulasi',
                ],
                [
                    'idx' => 4,
                    'nomor' => '04',
                    'judul' => 'Post-Test Kesadaran KAB',
                    'deskripsi' => 'Ukur peningkatan pengetahuan, sikap, dan rencana perilaku keamanan informasi setelah menyelesaikan seluruh simulasi.',
                    'terbuka' => $semuaSimulasi,
                    'selesai' => $sudahPost,
                    'syarat' => "Syarat buka: Selesaikan seluruh {$totalSkenario}/{$totalSkenario} skenario simulasi",
                    'url' => route('mahasiswa.kab.tampil', 'post_test'),
                    'cta_utama' => 'MULAI POST-TEST KAB →',
                    'cta_sekunder' => 'Tinjau Jawaban Post-Test',
                ],
                [
                    'idx' => 5,
                    'nomor' => '05',
                    'judul' => 'Evaluasi Kegunaan (SUS) & Rapor Akhir',
                    'deskripsi' => 'Isi 10 butir System Usability Scale (SUS) dan buka rapor akhir perbandingan Pre vs Post serta Knowing–Doing Gap.',
                    'terbuka' => $sudahPost,
                    'selesai' => $sudahSus,
                    'syarat' => 'Syarat buka: Selesaikan Tahap 04 (Post-Test KAB)',
                    'url' => route('mahasiswa.evaluasi-sus.index'),
                    'cta_utama' => $sudahSus ? 'LIHAT RAPOR SESI AKHIR →' : 'ISI EVALUASI SUS →',
                    'cta_sekunder' => 'Buka Rapor Akhir',
                ],
            ];
        @endphp

        <div class="space-y-3">
            @foreach ($daftarTahap as $item)
                @php
                    $adalahFokusUtama = $item['idx'] === $tahapAktifIndex;
                @endphp
                <div class="cp-panel rounded-sm p-5 sm:p-6 transition {{ $adalahFokusUtama ? 'border-l-[3px] border-l-[#FCEE0A] bg-[#191C2A]/70' : ($item['selesai'] ? 'border-l-[3px] border-l-[#00E599]' : (! $item['terbuka'] ? 'opacity-60' : '')) }}">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <div class="max-w-3xl">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="font-mono text-xs font-bold tabular-nums {{ $adalahFokusUtama ? 'text-[#FCEE0A]' : ($item['selesai'] ? 'text-[#00E599]' : 'text-[#9CA3B8]') }}">
                                    TAHAP {{ $item['nomor'] }}
                                </span>

                                @if ($item['selesai'])
                                    <span class="rounded-sm border border-[#00E599]/40 bg-[#00E599]/10 px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-[#00E599]">
                                        SELESAI ✓
                                    </span>
                                @elseif ($adalahFokusUtama)
                                    <span class="rounded-sm bg-[#FCEE0A] px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-[#090A0F]">
                                        MISI AKTIF
                                    </span>
                                @elseif ($item['terbuka'])
                                    <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-[#00F0FF]">
                                        TERBUKA
                                    </span>
                                @else
                                    <span class="rounded-sm border border-white/15 bg-[#090A0F] px-2 py-0.5 font-mono text-[10px] uppercase text-[#9CA3B8]">
                                        TERKUNCI
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-2 font-hud text-xl font-bold text-[#F3F4F6]">{{ $item['judul'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[#9CA3B8]">{{ $item['deskripsi'] }}</p>

                            @if (! $item['terbuka'])
                                <p class="mt-2 font-mono text-[11px] text-[#9CA3B8]">🔒 {{ $item['syarat'] }}</p>
                            @endif
                        </div>

                        <div class="shrink-0">
                            @if ($adalahFokusUtama && $item['terbuka'])
                                <a href="{{ $item['url'] }}" class="cp-btn-primary inline-flex min-h-[44px] items-center justify-center px-6 py-2.5 text-sm w-full lg:w-auto">
                                    {{ $item['cta_utama'] }}
                                </a>
                            @elseif ($item['terbuka'])
                                <a href="{{ $item['url'] }}" class="inline-flex min-h-[44px] w-full lg:w-auto items-center justify-center rounded-sm border border-white/15 bg-[#090A0F] px-5 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-[#00F0FF] hover:border-[#00F0FF] transition">
                                    {{ $item['cta_sekunder'] }} →
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
