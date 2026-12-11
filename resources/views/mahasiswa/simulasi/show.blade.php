@extends('layouts.mahasiswa', ['judulHalaman' => $skenario->kode_skenario . ' — ' . $skenario->judul_skenario])

@section('konten')
<div class="mx-auto max-w-5xl space-y-6">
    <!-- Navigasi Atas -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('mahasiswa.simulasi.index') }}" class="inline-flex min-h-[44px] items-center font-mono text-xs text-[#00F0FF] hover:underline">
            ← KEMBALI KE ARENA SIMULASI
        </a>
        <div class="flex items-center gap-2">
            <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-1 font-mono text-xs font-bold text-[#00F0FF]">
                {{ $skenario->kode_skenario }}
            </span>
            <span class="rounded-sm border border-white/15 bg-[#12141E] px-2.5 py-1 font-mono text-xs text-[#F3F4F6]">
                {{ $skenario->kategoriAncaman?->kode_kategori }}
            </span>
        </div>
    </div>

    <!-- Banner Wajib PRD (.cp-hazard-bar) -->
    <div class="cp-hazard-bar rounded-sm px-4 py-3 text-center font-mono text-xs sm:text-sm font-bold uppercase tracking-wider text-[#FCEE0A]">
        ⚠ SIMULASI EDUKASI SECURLAB — SEMUA KONTEN ADALAH REKAYASA
    </div>

    <!-- Judul Skenario -->
    <div class="cp-panel rounded-sm border-l-[3px] border-l-[#00F0FF] p-5 sm:p-6">
        <h1 class="font-hud text-2xl sm:text-3xl font-bold tracking-tight text-[#F3F4F6]">
            {{ $skenario->judul_skenario }}
        </h1>
    </div>

    <!-- Render Sandbox 2D Berdasarkan tipe_tampilan -->
    @switch($skenario->tipe_tampilan)
        @case('pesan_chat')
            <x-simulasi.pesan-chat :skenario="$skenario" />
            @break
        @case('halaman_login')
            <x-simulasi.halaman-login :skenario="$skenario" />
            @break
        @case('uji_sandi')
            <x-simulasi.uji-sandi :skenario="$skenario" />
            @break
        @default
            <x-simulasi.privasi-akun :skenario="$skenario" />
    @endswitch

    @if ($riwayat && $riwayat->opsiSimulasi)
        <!-- PANEL UMPAN BALIK PASCA-KUNCI (TACTICAL FEEDBACK REVEAL) -->
        @php
            $opsiDipilih = $riwayat->opsiSimulasi;
        @endphp
        <section class="cp-panel cp-cut-md cp-reveal rounded-sm border-l-[3px] p-6 sm:p-8 {{ $opsiDipilih->adalah_benar ? 'border-l-[#00E599]' : 'border-l-[#FF003C]' }}">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
                <div>
                    <span class="inline-block rounded-sm px-2.5 py-1 font-mono text-xs font-bold uppercase tracking-wider {{ $opsiDipilih->adalah_benar ? 'bg-[#00E599]/15 text-[#00E599] border border-[#00E599]/50' : 'bg-[#FF003C]/15 text-[#FF003C] border border-[#FF003C]/50' }}">
                        {{ $opsiDipilih->adalah_benar ? '✓ BREACH PREVENTED' : '✕ SYSTEM COMPROMISED' }}
                    </span>
                    <h2 class="mt-2 font-hud text-2xl font-bold text-[#F3F4F6]">
                        Keputusan Opsi [{{ $opsiDipilih->label_opsi }}] — Skor <span class="font-mono tabular-nums {{ $opsiDipilih->adalah_benar ? 'text-[#00E599]' : 'text-[#FF003C]' }}">{{ $opsiDipilih->bobot_skor }} / 100</span>
                    </h2>
                </div>
                <span class="rounded-sm border border-white/15 bg-[#090A0F] px-3 py-1.5 font-mono text-xs tabular-nums text-[#9CA3B8]">
                    1x Kunci Permanen &bull; {{ $riwayat->durasi_detik ?? 0 }} dtk
                </span>
            </div>

            <div class="mt-5 space-y-4">
                <div class="border-l-[3px] border-[#00F0FF] bg-[#090A0F] p-4">
                    <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">ANALISIS KEPUTUSAN ANDA:</p>
                    <p class="mt-1 text-sm leading-relaxed text-[#F3F4F6]">{{ $opsiDipilih->penjelasan_umpan_balik }}</p>
                </div>

                @if (! $opsiDipilih->adalah_benar && $opsiTerbaik)
                    <div class="border-l-[3px] border-[#00E599] bg-[#090A0F] p-4">
                        <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00E599]">
                            TINDAKAN PERTAHANAN OPTIMAL — OPSI [{{ $opsiTerbaik->label_opsi }}] ({{ $opsiTerbaik->bobot_skor }} POIN):
                        </p>
                        <p class="mt-1 text-sm font-semibold text-[#F3F4F6]">{{ $opsiTerbaik->teks_tindakan }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#9CA3B8]">{{ $opsiTerbaik->penjelasan_umpan_balik }}</p>
                    </div>
                @endif

                <div class="border-l-[3px] border-[#FCEE0A] bg-[#090A0F] p-4">
                    <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#FCEE0A]">INDIKATOR ANCAMAN &amp; PROTOKOL PELAPORAN:</p>
                    <p class="mt-1 text-sm leading-relaxed text-[#F3F4F6]">{{ $skenario->catatan_indikator }}</p>
                </div>
            </div>

            <!-- Daftar Seluruh Opsi (Mode Baca) -->
            <div class="mt-6 space-y-2">
                @foreach ($skenario->opsiSimulasi as $opsi)
                    <div class="flex items-start gap-3 rounded-sm border p-3.5 text-sm {{ $opsi->id === $opsiDipilih->id ? 'border-[#00F0FF] bg-[#191C2A]' : ($opsi->adalah_benar ? 'border-[#00E599]/40 bg-[#090A0F]' : 'border-white/10 bg-[#090A0F] opacity-65') }}">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-sm border border-white/15 bg-[#12141E] font-mono text-xs font-bold text-[#00F0FF]">
                            [{{ $opsi->label_opsi }}]
                        </span>
                        <p class="flex-1 text-[#F3F4F6]">{{ $opsi->teks_tindakan }}</p>
                        <span class="shrink-0 font-mono text-xs font-bold tabular-nums {{ $opsi->adalah_benar ? 'text-[#00E599]' : 'text-[#9CA3B8]' }}">
                            {{ $opsi->bobot_skor }} poin
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5">
                <a href="{{ route('mahasiswa.simulasi.index') }}"
                   class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#090A0F] px-5 py-2.5 font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">
                    ← DAFTAR SKENARIO
                </a>

                @if ($skenarioBerikutnya)
                    <a href="{{ route('mahasiswa.simulasi.show', $skenarioBerikutnya->kode_skenario) }}"
                       class="cp-btn-primary inline-flex min-h-[44px] items-center px-6 py-2.5 text-sm">
                        SKENARIO BERIKUTNYA ({{ $skenarioBerikutnya->kode_skenario }}) →
                    </a>
                @elseif ($semuaSimulasiSelesai)
                    <a href="{{ route('mahasiswa.kab.tampil', 'post_test') }}"
                       class="cp-btn-primary inline-flex min-h-[44px] items-center px-6 py-2.5 text-sm">
                        SEMUA SIMULASI SELESAI — LANJUT POST-TEST KAB →
                    </a>
                @endif
            </div>
        </section>
    @else
        <!-- TACTICAL DECISION CARDS [A] - [D] (1X PERCOBAAN) -->
        <form id="form-simulasi-2d"
              method="POST"
              action="{{ route('mahasiswa.simulasi.store', $skenario->kode_skenario) }}"
              data-submit-lock
              class="cp-panel rounded-sm p-6 sm:p-8 space-y-5">
            @csrf
            <input type="hidden" id="input-durasi-detik" name="durasi_detik" value="5">

            <div>
                <h2 class="font-hud text-2xl font-bold text-[#F3F4F6]">
                    PILIH KEPUTUSAN TAKTIS ANDA (1X KUNCI PERMANEN)
                </h2>
                <p class="mt-1 text-xs text-[#9CA3B8]">
                    Gunakan inspektor/simulator di atas untuk menganalisis bukti, lalu pilih satu tindakan respons di bawah ini.
                </p>
            </div>

            <div class="space-y-3">
                @foreach ($skenario->opsiSimulasi as $opsi)
                    <label class="flex min-h-[56px] items-start gap-4 rounded-sm border border-white/15 bg-[#090A0F] p-4 cursor-pointer transition hover:border-[#00F0FF] has-[:checked]:border-[#FCEE0A] has-[:checked]:border-l-[3px] has-[:checked]:bg-[#191C2A]">
                        <input type="radio" name="opsi_simulasi_id" value="{{ $opsi->id }}"
                               @checked((int) old('opsi_simulasi_id') === $opsi->id)
                               required
                               class="mt-1 h-4 w-4 border-white/25 bg-[#12141E] text-[#FCEE0A]">
                        <span class="flex h-7 px-2 shrink-0 items-center justify-center rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 font-mono text-xs font-bold text-[#00F0FF]">
                            [{{ $opsi->label_opsi }}]
                        </span>
                        <span class="text-sm leading-relaxed text-[#F3F4F6]">{{ $opsi->teks_tindakan }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="cp-btn-primary min-h-[48px] px-7 py-3 text-sm cursor-pointer">
                    KUNCI KEPUTUSAN &amp; REVEAL HASIL →
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
