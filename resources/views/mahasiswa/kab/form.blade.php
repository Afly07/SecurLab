@extends('layouts.mahasiswa', ['judulHalaman' => $labelTahap])

@section('konten')
@php
    $labelDimensi = [
        'knowledge' => 'Dimensi Pengetahuan Objektif (Knowledge — Benar / Salah)',
        'attitude' => 'Dimensi Sikap (Attitude — Skala Likert 1–5)',
        'behavior' => 'Dimensi Perilaku (Behavior — Skala Likert 1–5)',
    ];
    $labelLikert = [
        1 => 'Sangat Tidak Setuju',
        2 => 'Tidak Setuju',
        3 => 'Netral / Ragu',
        4 => 'Setuju',
        5 => 'Sangat Setuju',
    ];
    $labelTombolTahap = match ($tahap) {
        'pre_test' => 'PRE-TEST',
        'post_test' => 'POST-TEST',
        'retensi' => 'RETENSI',
        default => 'JAWABAN',
    };
@endphp

<div class="mx-auto max-w-4xl space-y-6">
    <section class="cp-panel rounded-sm border-l-[3px] border-l-[#FCEE0A] p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">
                    // INSTRUMEN KESADARAN KEAMANAN INFORMASI (KAB v3.0)
                </span>
                <h1 class="mt-1 font-hud text-3xl font-bold tracking-tight text-[#F3F4F6]">
                    {{ strtoupper($labelTahap) }}
                </h1>
                <p class="mt-2 max-w-[68ch] text-sm leading-relaxed text-[#9CA3B8]">
                    Bagian <strong class="text-[#F3F4F6]">Pengetahuan (K1–K5)</strong> berupa pernyataan objektif <strong class="text-[#F3F4F6]">BENAR / SALAH</strong>. Bagian <strong class="text-[#F3F4F6]">Sikap &amp; Perilaku (A1–B5)</strong> menggunakan skala <strong class="text-[#F3F4F6]">1 (Sangat Tidak Setuju)</strong> s.d. <strong class="text-[#F3F4F6]">5 (Sangat Setuju)</strong> sesuai kondisi aktual Anda.
                </p>
            </div>

            @if ($sudahSelesai)
                <span class="rounded-sm border border-[#00E599]/40 bg-[#00E599]/10 px-3 py-1.5 font-mono text-xs font-bold uppercase text-[#00E599]">
                    TERSIMPAN ✓
                </span>
            @endif
        </div>

        @if ($sudahSelesai && $indeksTahap)
            <div class="mt-6 grid grid-cols-2 divide-y divide-white/10 border-t border-white/10 pt-5 sm:grid-cols-4 sm:divide-y-0 sm:divide-x">
                <div class="pr-4 pb-3 sm:pb-0">
                    <p class="font-mono text-[10px] uppercase text-[#9CA3B8]">Knowledge (0–100%)</p>
                    <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00F0FF]">{{ number_format($indeksTahap['knowledge'], 1) }}%</p>
                </div>
                <div class="sm:px-4 pb-3 sm:pb-0">
                    <p class="font-mono text-[10px] uppercase text-[#9CA3B8]">Attitude (0–100%)</p>
                    <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00F0FF]">{{ number_format($indeksTahap['attitude'], 1) }}%</p>
                </div>
                <div class="pt-3 sm:pt-0 sm:px-4">
                    <p class="font-mono text-[10px] uppercase text-[#9CA3B8]">Behavior (0–100%)</p>
                    <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00F0FF]">{{ number_format($indeksTahap['behavior'], 1) }}%</p>
                </div>
                <div class="pt-3 sm:pt-0 sm:pl-4">
                    <p class="font-mono text-[10px] uppercase text-[#9CA3B8]">Rata-rata Indeks</p>
                    <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00E599]">{{ number_format($indeksTahap['rata_rata'], 1) }}%</p>
                </div>
            </div>
        @endif
    </section>

    <form method="POST"
          action="{{ route('mahasiswa.kab.simpan', $tahap) }}"
          data-submit-lock
          @if(! $sudahSelesai) data-likert-form data-total-items="{{ $daftarPertanyaan->count() }}" @endif
          class="space-y-8">
        @csrf

        @foreach (['knowledge', 'attitude', 'behavior'] as $dimensi)
            @php
                $butirDimensi = $daftarPertanyaan->where('dimensi', $dimensi);
            @endphp

            @if ($butirDimensi->isNotEmpty())
                <section class="space-y-4">
                    <div class="border-l-[3px] border-[#00F0FF] pl-3">
                        <h2 class="font-hud text-xl font-bold uppercase tracking-tight text-[#F3F4F6]">
                            {{ $labelDimensi[$dimensi] }}
                        </h2>
                    </div>

                    @foreach ($butirDimensi as $butir)
                        @php
                            $nilaiMentah = old("jawaban.{$butir->id}", $petaJawaban->has($butir->id) ? (string) $petaJawaban[$butir->id] : null);
                            $nilaiTerpilih = $nilaiMentah !== null && $nilaiMentah !== '' ? (int) $nilaiMentah : null;
                        @endphp

                        <div class="cp-panel rounded-sm p-5 sm:p-6">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-xs font-bold text-[#00F0FF]">
                                    {{ $butir->kode_butir }}
                                </span>
                                <span class="font-mono text-[11px] uppercase text-[#9CA3B8]">
                                    {{ $butir->kategoriAncaman?->kode_kategori ?? 'UMUM' }}
                                </span>
                            </div>

                            <p class="mt-3 text-sm sm:text-base leading-relaxed text-[#F3F4F6]">
                                {{ $butir->teks_pertanyaan }}
                            </p>

                            @if ($butir->tipe_jawaban === 'objektif_bs')
                                <!-- Kartu Pilihan Biner [BENAR] / [SALAH] (min-h-[48px]) -->
                                <div class="mt-4 grid grid-cols-2 gap-3">
                                    @foreach ([1 => 'BENAR', 0 => 'SALAH'] as $nilaiBiner => $teksBiner)
                                        <label class="flex min-h-[48px] items-center justify-center gap-2 rounded-sm border px-4 py-2.5 text-center font-mono text-xs sm:text-sm font-bold tracking-wider transition {{ $sudahSelesai ? 'cursor-default' : 'cursor-pointer hover:border-[#00F0FF]' }} {{ $nilaiTerpilih === $nilaiBiner ? 'border-[#FCEE0A] bg-[#FCEE0A] text-[#090A0F]' : 'border-white/15 bg-[#090A0F] text-[#F3F4F6]' }} has-[:checked]:border-[#FCEE0A] has-[:checked]:bg-[#FCEE0A] has-[:checked]:text-[#090A0F]">
                                            <input type="radio"
                                                   name="jawaban[{{ $butir->id }}]"
                                                   value="{{ $nilaiBiner }}"
                                                   @checked($nilaiTerpilih === $nilaiBiner)
                                                   @disabled($sudahSelesai)
                                                   required
                                                   class="sr-only">
                                            <span>[{{ $teksBiner }}]</span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <!-- Segmented Likert Chips 1 - 5 (min-h-[48px], tanpa membocorkan skor_terbalik) -->
                                <div class="mt-4 grid grid-cols-5 gap-2">
                                    @foreach ($labelLikert as $angka => $keterangan)
                                        <label class="flex min-h-[48px] flex-col items-center justify-center rounded-sm border px-2 py-2 text-center transition {{ $sudahSelesai ? 'cursor-default' : 'cursor-pointer hover:border-[#00F0FF]' }} {{ $nilaiTerpilih === $angka ? 'border-[#FCEE0A] bg-[#FCEE0A] text-[#090A0F]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }} has-[:checked]:border-[#FCEE0A] has-[:checked]:bg-[#FCEE0A] has-[:checked]:text-[#090A0F]">
                                            <input type="radio"
                                                   name="jawaban[{{ $butir->id }}]"
                                                   value="{{ $angka }}"
                                                   @checked($nilaiTerpilih === $angka)
                                                   @disabled($sudahSelesai)
                                                   required
                                                   class="sr-only">
                                            <span class="font-mono text-base font-bold tabular-nums">{{ $angka }}</span>
                                            <span class="mt-0.5 hidden text-[10px] font-medium leading-tight sm:block">{{ $keterangan }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-1.5 flex justify-between font-mono text-[10px] text-[#9CA3B8] sm:hidden">
                                    <span>1: Sangat Tidak Setuju</span>
                                    <span>5: Sangat Setuju</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </section>
            @endif
        @endforeach

        @if (! $sudahSelesai)
            <!-- Sticky Completion Dock -->
            <div class="sticky bottom-4 z-20 rounded-sm border border-white/15 bg-[#191C2A]/95 p-4 shadow-2xl backdrop-blur-md">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div class="flex-1 max-w-xs">
                        <div class="flex items-center justify-between font-mono text-xs">
                            <span id="cp-dock-counter" class="font-bold tabular-nums text-[#FCEE0A]">0 / {{ $daftarPertanyaan->count() }} TERJAWAB</span>
                            <span class="text-[10px] uppercase text-[#9CA3B8]">WAJIB LENGKAP</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-sm bg-[#090A0F]">
                            <div id="cp-dock-bar" class="h-1.5 w-0 bg-[#FCEE0A] transition-all duration-200"></div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('mahasiswa.dasbor') }}" class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2 font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">
                            BATAL
                        </a>
                        <button id="cp-dock-submit" type="submit" class="cp-btn-primary min-h-[44px] px-6 py-2.5 text-sm cursor-pointer">
                            SIMPAN {{ $labelTombolTahap }} →
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <a href="{{ route('mahasiswa.dasbor') }}" class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#12141E] px-5 py-2.5 font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">
                    ← KEMBALI KE DASBOR
                </a>
                @if ($tahap === 'pre_test')
                    <a href="{{ route('mahasiswa.modul.index') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-6 py-2.5 text-sm">
                        LANJUT KE MODUL PEMBELAJARAN →
                    </a>
                @else
                    <a href="{{ route('mahasiswa.evaluasi-sus.index') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-6 py-2.5 text-sm">
                        LIHAT RAPOR &amp; EVALUASI SUS →
                    </a>
                @endif
            </div>
        @endif
    </form>
</div>
@endsection
