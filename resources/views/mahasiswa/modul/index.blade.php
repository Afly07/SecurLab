@extends('layouts.mahasiswa', ['judulHalaman' => 'Tahap 2 — Modul Pembelajaran'])

@section('konten')
<div class="space-y-6">
    <div class="cp-panel rounded-sm border-l-[3px] border-l-[#FCEE0A] p-6">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// TAHAP 02 — KURIKULUM MICRO-LEARNING</span>
                <h1 class="mt-1 font-hud text-3xl font-bold tracking-tight text-[#F3F4F6]">MODUL PEMBELAJARAN BERBASIS RISET</h1>
                <p class="mt-1 text-sm text-[#9CA3B8]">Pelajari materi 4–5 menit beserta studi kasus SIMAK/Silayar dan latihan Micro-Check sebelum masuk ke Arena Simulasi 2D.</p>
            </div>

            <a href="{{ route('mahasiswa.simulasi.index') }}"
               class="cp-btn-primary inline-flex min-h-[44px] shrink-0 items-center justify-center px-6 py-2.5 text-sm">
                MASUK ARENA SIMULASI 2D →
            </a>
        </div>

        <!-- Filter Tab Instan + Input Pencarian Bersih -->
        <div class="mt-6 flex flex-col justify-between gap-4 border-t border-white/10 pt-4 md:flex-row md:items-center">
            <div class="flex flex-wrap items-center gap-1 border-b border-white/10 md:border-b-0 font-mono text-xs">
                <button type="button"
                        data-modul-tab=""
                        data-active="{{ $kodeKategori === '' ? 'true' : 'false' }}"
                        class="min-h-[44px] border-b-2 px-3.5 font-bold uppercase tracking-wider transition cursor-pointer {{ $kodeKategori === '' ? 'border-[#FCEE0A] text-[#FCEE0A]' : 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' }}">
                    SEMUA
                </button>
                @foreach ($daftarKategori as $kat)
                    <button type="button"
                            data-modul-tab="{{ $kat->kode_kategori }}"
                            data-active="{{ $kodeKategori === $kat->kode_kategori ? 'true' : 'false' }}"
                            class="min-h-[44px] border-b-2 px-3.5 font-bold uppercase tracking-wider transition cursor-pointer {{ $kodeKategori === $kat->kode_kategori ? 'border-[#FCEE0A] text-[#FCEE0A]' : 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' }}">
                        {{ $kat->kode_kategori }}
                    </button>
                @endforeach
            </div>

            <form method="GET" action="{{ route('mahasiswa.modul.index') }}" class="w-full md:w-80">
                <input id="input-cari-modul-instan" type="text" name="cari" value="{{ $kataKunci }}"
                       placeholder="Filter instan: OTP, SIMAK, .apk, KTM..."
                       class="min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2 text-xs text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </form>
        </div>
    </div>

    <div id="pesan-modul-kosong" class="{{ $daftarModul->isEmpty() ? '' : 'hidden' }} cp-panel rounded-sm p-10 text-center">
        <p class="font-mono text-sm text-[#9CA3B8]">Tidak ada modul edukasi yang cocok dengan filter pencarian.</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($daftarModul as $modul)
            @php
                $katKode = $modul->kategoriAncaman?->kode_kategori ?? '';
                $teksCari = $modul->judul_modul . ' ' . $modul->ringkasan . ' ' . $katKode;
            @endphp
            <article data-modul-card
                     data-kategori="{{ $katKode }}"
                     data-search="{{ $teksCari }}"
                     class="cp-panel cp-panel-interactive flex flex-col justify-between rounded-sm p-6">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                            {{ $katKode }}
                        </span>
                        <span class="font-mono text-xs tabular-nums text-[#00E599]">~{{ $modul->estimasi_menit }} MNT BACA</span>
                    </div>

                    <h2 class="mt-4 font-hud text-2xl font-bold leading-snug text-[#F3F4F6]">
                        {{ $modul->judul_modul }}
                    </h2>

                    <p class="mt-2.5 text-sm leading-relaxed text-[#9CA3B8]">
                        {{ $modul->ringkasan }}
                    </p>
                </div>

                <div class="mt-6 border-t border-white/10 pt-4">
                    <a href="{{ route('mahasiswa.modul.show', $modul->slug) }}"
                       class="inline-flex min-h-[44px] w-full items-center justify-center rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-[#00F0FF] hover:border-[#00F0FF] hover:bg-[#191C2A] transition">
                        BACA MODUL &amp; MICRO-CHECK →
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
