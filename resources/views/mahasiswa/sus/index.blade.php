@extends('layouts.mahasiswa', ['judulHalaman' => $evaluasi ? 'Rapor Akhir & Skor SUS' : 'Tahap 5 — Evaluasi SUS'])

@section('konten')
@if ($evaluasi)
    <!-- RINGKASAN SESI LENGKAP SETELAH TAHAP 5 SELESAI (TANPA CARD-IN-CARD) -->
    <div class="space-y-8">
        <section class="cp-panel rounded-sm border-l-[3px] border-l-[#00E599]">
            <div class="border-b border-white/10 p-6 sm:p-8">
                <span class="inline-block rounded-sm border border-[#00E599]/40 bg-[#00E599]/10 px-3 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00E599]">
                    ✓ SELURUH 5 TAHAP TUNTAS
                </span>
                <h1 class="mt-3 font-hud text-3xl font-bold tracking-tight text-[#F3F4F6]">
                    RAPOR KESADARAN KEAMANAN INFORMASI &amp; SUS
                </h1>
                <p class="mt-1 text-sm text-[#9CA3B8]">
                    Partisipan: <strong class="text-[#F3F4F6]">{{ $mahasiswa->nama }}</strong> (<span class="font-mono tabular-nums text-[#00F0FF]">{{ $mahasiswa->nim }}</span>).
                </p>
            </div>

            @php
                $selisihKab = $ringkasan['post_test']['rata_rata'] - $ringkasan['pre_test']['rata_rata'];
            @endphp

            <div class="grid grid-cols-2 divide-y divide-white/10 sm:grid-cols-4 sm:divide-y-0 sm:divide-x">
                <div class="p-5">
                    <p class="font-mono text-[11px] uppercase text-[#9CA3B8]">Rata Pre-Test KAB</p>
                    <p class="mt-1.5 font-mono text-2xl font-bold tabular-nums text-[#F3F4F6]">{{ number_format($ringkasan['pre_test']['rata_rata'], 1) }}</p>
                </div>
                <div class="p-5">
                    <p class="font-mono text-[11px] uppercase text-[#9CA3B8]">Rata Post-Test KAB</p>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-bold tabular-nums text-[#00F0FF]">{{ number_format($ringkasan['post_test']['rata_rata'], 1) }}</span>
                        <span class="font-mono text-xs tabular-nums {{ $selisihKab >= 0 ? 'text-[#00E599]' : 'text-[#FF003C]' }}">
                            ({{ $selisihKab >= 0 ? '+' : '' }}{{ number_format($selisihKab, 1) }})
                        </span>
                    </div>
                </div>
                <div class="p-5">
                    <p class="font-mono text-[11px] uppercase text-[#9CA3B8]">Rata Simulasi 2D</p>
                    <p class="mt-1.5 font-mono text-2xl font-bold tabular-nums text-[#00E599]">{{ number_format($ringkasan['rata_simulasi'] ?? 0, 1) }}</p>
                </div>
                <div class="p-5">
                    <p class="font-mono text-[11px] uppercase text-[#9CA3B8]">Skor SUS &amp; Kategori</p>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-bold tabular-nums text-[#FCEE0A]">{{ number_format($evaluasi->skor_sus, 1) }}</span>
                        <span class="rounded-sm border px-2 py-0.5 font-mono text-[10px] font-bold uppercase {{ $evaluasi->kategori_kelayakan === 'Acceptable' ? 'border-[#00E599]/50 bg-[#00E599]/10 text-[#00E599]' : ($evaluasi->kategori_kelayakan === 'Marginal' ? 'border-[#FCEE0A]/50 bg-[#FCEE0A]/10 text-[#FCEE0A]' : 'border-[#FF003C]/50 bg-[#FF003C]/10 text-[#FF003C]') }}">
                            {{ $evaluasi->kategori_kelayakan }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Perbandingan Dimensi KAB -->
            <section class="cp-panel rounded-sm p-6">
                <h2 class="font-hud text-xl font-bold text-[#F3F4F6]">PERBANDINGAN INDEKS KAB (PRE VS POST)</h2>
                <div class="mt-4 divide-y divide-white/10">
                    @foreach (['knowledge' => 'Knowledge (Pengetahuan)', 'attitude' => 'Attitude (Sikap)', 'behavior' => 'Behavior (Perilaku)'] as $kunci => $judul)
                        @php
                            $pre = $ringkasan['pre_test'][$kunci];
                            $post = $ringkasan['post_test'][$kunci];
                        @endphp
                        <div class="py-3.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-[#F3F4F6]">{{ $judul }}</span>
                                <span class="font-mono tabular-nums text-[#9CA3B8]">
                                    Pre <strong class="text-[#F3F4F6]">{{ number_format($pre, 1) }}</strong> → Post <strong class="text-[#00E599]">{{ number_format($post, 1) }}</strong>
                                </span>
                            </div>
                            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-sm bg-[#090A0F]">
                                <div class="h-full bg-[#00F0FF]" style="width: {{ min(100, max(0, $post)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($ringkasan['knowing_doing_gap'] !== null)
                    <div class="mt-4 border-l-[3px] border-[#FCEE0A] bg-[#090A0F] p-4 text-xs">
                        <span class="font-mono font-bold tabular-nums text-[#FCEE0A]">KOMPARASI GAP (B_PRE − SIMULASI): {{ number_format($ringkasan['knowing_doing_gap'], 1) }} POIN</span>
                        <p class="mt-1 leading-relaxed text-[#9CA3B8]">
                            Selisih skala seragam 0–100% antara perilaku awal (Behavior Pre-Test: {{ number_format($ringkasan['pre_test']['behavior'], 1) }}%) dengan tindakan aktual di Arena Simulasi ({{ number_format($ringkasan['rata_simulasi'] ?? 0, 1) }}%).
                        </p>
                    </div>
                @endif

                <div class="mt-4 border-t border-white/10 pt-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-mono text-[11px] font-bold uppercase text-[#00F0FF]">FASE RETENSI (1–2 MINGGU PASCA-SESI)</p>
                        <p class="text-xs text-[#9CA3B8]">
                            @if (!empty($ringkasan['retensi']['lengkap']))
                                Rata-rata Retensi KAB: <strong class="font-mono text-[#00E599]">{{ number_format($ringkasan['retensi']['rata_rata'], 1) }}%</strong>
                            @else
                                Opsional bagi subsampel evaluasi retensi tertunda.
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('mahasiswa.kab.tampil', 'retensi') }}"
                       class="inline-flex min-h-[40px] items-center rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-4 py-2 font-mono text-xs font-bold text-[#00F0FF] hover:bg-[#00F0FF]/20 transition">
                        {{ !empty($ringkasan['retensi']['lengkap']) ? 'LIHAT RETENSI →' : 'BUKA RETENSI →' }}
                    </a>
                </div>
            </section>

            <!-- Rekap 6 Skenario -->
            <section class="cp-panel rounded-sm p-6">
                <h2 class="font-hud text-xl font-bold text-[#F3F4F6]">REKAP KEPUTUSAN ARENA SIMULASI 2D</h2>
                <div class="mt-4 divide-y divide-white/10">
                    @foreach ($mahasiswa->riwayatSimulasi->sortBy(fn ($r) => $r->opsiSimulasi?->skenarioSimulasi?->urutan) as $riwayat)
                        @php
                            $opsi = $riwayat->opsiSimulasi;
                            $skenario = $opsi?->skenarioSimulasi;
                        @endphp
                        @if ($skenario && $opsi)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-[#00F0FF]">{{ $skenario->kode_skenario }}</span>
                                        <span class="truncate text-xs font-medium text-[#F3F4F6]">{{ $skenario->judul_skenario }}</span>
                                    </div>
                                    <p class="mt-0.5 font-mono text-[11px] tabular-nums text-[#9CA3B8]">Opsi [{{ $opsi->label_opsi }}] &bull; {{ $riwayat->durasi_detik ?? 0 }} dtk</p>
                                </div>
                                <span class="shrink-0 rounded-sm border px-2.5 py-1 font-mono text-xs font-bold tabular-nums {{ $opsi->adalah_benar ? 'border-[#00E599]/50 bg-[#00E599]/10 text-[#00E599]' : 'border-[#FF003C]/50 bg-[#FF003C]/10 text-[#FF003C]' }}">
                                    {{ $opsi->bobot_skor }} POIN
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@else
    <!-- FORMULIR PENGISIAN 10 BUTIR SUS DENGAN SEGMENTED CHIPS & STICKY DOCK -->
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="cp-panel rounded-sm border-l-[3px] border-l-[#FCEE0A] p-6 sm:p-8">
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// TAHAP 05 — SYSTEM USABILITY SCALE (SUS)</span>
            <h1 class="mt-1 font-hud text-3xl font-bold tracking-tight text-[#F3F4F6]">EVALUASI KEGUNAAN SISTEM SECURLAB</h1>
            <p class="mt-2 max-w-[68ch] text-sm leading-relaxed text-[#9CA3B8]">
                Berikan penilaian pengalaman Anda menggunakan SecurLab pada skala <strong class="text-[#F3F4F6]">1 (Sangat Tidak Setuju)</strong> hingga <strong class="text-[#F3F4F6]">5 (Sangat Setuju)</strong>.
            </p>
        </section>

        <form method="POST"
              action="{{ route('mahasiswa.evaluasi-sus.store') }}"
              data-submit-lock
              data-likert-form
              data-total-items="10"
              class="space-y-4">
            @csrf

            @foreach ($pernyataanSus as $nomor => $teks)
                @php
                    $namaKolom = "p{$nomor}";
                    $nilaiLama = (int) old($namaKolom, 0);
                @endphp
                <div class="cp-panel rounded-sm p-5 sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-xs font-bold tabular-nums text-[#00F0FF]">
                            SUS-{{ str_pad((string) $nomor, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="font-mono text-[11px] uppercase text-[#9CA3B8]">
                            {{ $nomor % 2 === 1 ? 'Butir Positif' : 'Butir Kontrol' }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm sm:text-base leading-relaxed text-[#F3F4F6]">{{ $teks }}</p>

                    <div class="mt-4 grid grid-cols-5 gap-2">
                        @foreach ([1 => 'Sangat Tidak Setuju', 2 => 'Tidak Setuju', 3 => 'Netral', 4 => 'Setuju', 5 => 'Sangat Setuju'] as $skor => $ket)
                            <label class="flex min-h-[48px] flex-col items-center justify-center rounded-sm border px-2 py-2 text-center cursor-pointer transition hover:border-[#00F0FF] {{ $nilaiLama === $skor ? 'border-[#FCEE0A] bg-[#FCEE0A] text-[#090A0F]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }} has-[:checked]:border-[#FCEE0A] has-[:checked]:bg-[#FCEE0A] has-[:checked]:text-[#090A0F]">
                                <input type="radio" name="{{ $namaKolom }}" value="{{ $skor }}" @checked($nilaiLama === $skor) required class="sr-only">
                                <span class="font-mono text-base font-bold tabular-nums">{{ $skor }}</span>
                                <span class="mt-0.5 hidden text-[10px] font-medium leading-tight sm:block">{{ $ket }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="cp-panel rounded-sm p-5 sm:p-6">
                <label for="komentar_saran" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Komentar atau Saran Pengembangan (Opsional)
                </label>
                <textarea id="komentar_saran" name="komentar_saran" rows="3"
                          placeholder="Tuliskan kesan atau masukan Anda mengenai antarmuka maupun simulasi SecurLab..."
                          class="mt-2 w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-3 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">{{ old('komentar_saran') }}</textarea>
            </div>

            <!-- Sticky Completion Dock -->
            <div class="sticky bottom-4 z-20 rounded-sm border border-white/15 bg-[#191C2A]/95 p-4 shadow-2xl backdrop-blur-md">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div class="flex-1 max-w-xs">
                        <div class="flex items-center justify-between font-mono text-xs">
                            <span id="cp-dock-counter" class="font-bold tabular-nums text-[#FCEE0A]">0 / 10 TERJAWAB</span>
                            <span class="text-[10px] uppercase text-[#9CA3B8]">SUS 01–10</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-sm bg-[#090A0F]">
                            <div id="cp-dock-bar" class="h-1.5 w-0 bg-[#FCEE0A] transition-all duration-200"></div>
                        </div>
                    </div>

                    <button id="cp-dock-submit" type="submit" class="cp-btn-primary min-h-[44px] px-6 py-2.5 text-sm cursor-pointer">
                        SIMPAN SUS &amp; BUKA RAPOR AKHIR →
                    </button>
                </div>
            </div>
        </form>
    </div>
@endif
@endsection
