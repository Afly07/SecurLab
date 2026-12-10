@extends('layouts.mahasiswa', ['judulHalaman' => $skenario->kode_skenario . ' — ' . $skenario->judul_skenario])

@section('konten')
<div class="mx-auto max-w-5xl space-y-6">
    <!-- Navigasi Atas -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('mahasiswa.simulasi.index') }}" class="font-mono text-xs text-cyan-400 hover:text-cyan-300">
            ← KEMBALI KE ARENA SIMULASI
        </a>
        <div class="flex items-center gap-2">
            <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-1 font-mono text-xs font-bold text-cyan-400">
                {{ $skenario->kode_skenario }}
            </span>
            <span class="rounded-md border border-slate-700 bg-slate-900 px-2.5 py-1 font-mono text-xs text-slate-300">
                {{ $skenario->kategoriAncaman?->kode_kategori }}
            </span>
        </div>
    </div>

    <!-- Banner Wajib PRD -->
    <div class="rounded-xl border border-amber-400/50 bg-amber-500/10 px-4 py-3 text-center font-mono text-xs sm:text-sm font-bold tracking-wider text-amber-300">
        ⚠ SIMULASI EDUKASI SECURLAB — SEMUA KONTEN ADALAH REKAYASA
    </div>

    <!-- Judul Skenario -->
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6">
        <h1 class="font-mono text-xl sm:text-2xl font-bold tracking-wide text-slate-100">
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
        <!-- PANEL UMPAN BALIK INSTAN (MODE BACA SAJA SETELAH 1X PERCOBAAN) -->
        @php
            $opsiDipilih = $riwayat->opsiSimulasi;
        @endphp
        <div class="rounded-2xl border p-6 sm:p-8 {{ $opsiDipilih->adalah_benar ? 'border-emerald-500/50 bg-emerald-500/10' : 'border-rose-500/50 bg-rose-500/10' }}">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="font-mono text-xs font-bold tracking-wider {{ $opsiDipilih->adalah_benar ? 'text-emerald-300' : 'text-rose-300' }}">
                        {{ $opsiDipilih->adalah_benar ? '✓ KEPUTUSAN TEPAT & AMAN' : '✕ KEPUTUSAN BERISIKO / KURANG TEPAT' }}
                    </span>
                    <h2 class="mt-1 font-mono text-xl font-bold text-slate-100">
                        Anda Memilih Opsi {{ $opsiDipilih->label_opsi }} — Skor {{ $opsiDipilih->bobot_skor }} / 100
                    </h2>
                </div>
                <span class="rounded-lg border border-slate-700 bg-slate-950/80 px-3 py-1.5 font-mono text-xs text-slate-300">
                    1x Percobaan Terkunci &bull; {{ $riwayat->durasi_detik ?? 0 }} dtk
                </span>
            </div>

            <div class="mt-4 rounded-xl border border-slate-800 bg-slate-950/90 p-4">
                <p class="font-mono text-xs font-semibold text-cyan-400">ANALISIS TINDAKAN ANDA:</p>
                <p class="mt-1 text-sm leading-relaxed text-slate-200">{{ $opsiDipilih->penjelasan_umpan_balik }}</p>
            </div>

            @if (! $opsiDipilih->adalah_benar && $opsiTerbaik)
                <div class="mt-4 rounded-xl border border-emerald-500/35 bg-slate-950/90 p-4">
                    <p class="font-mono text-xs font-semibold text-emerald-400">
                        TINDAKAN PALING AMAN (OPSI {{ $opsiTerbaik->label_opsi }} — {{ $opsiTerbaik->bobot_skor }} POIN):
                    </p>
                    <p class="mt-1 text-sm font-medium text-slate-100">{{ $opsiTerbaik->teks_tindakan }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">{{ $opsiTerbaik->penjelasan_umpan_balik }}</p>
                </div>
            @endif

            <div class="mt-4 rounded-xl border border-amber-400/40 bg-slate-950/90 p-4">
                <p class="font-mono text-xs font-semibold text-amber-300">CATATAN INDIKATOR ANCAMAN:</p>
                <p class="mt-1 text-sm leading-relaxed text-slate-300">{{ $skenario->catatan_indikator }}</p>
            </div>

            <!-- Daftar Seluruh Opsi (Mode Baca) -->
            <div class="mt-6 space-y-2.5">
                @foreach ($skenario->opsiSimulasi as $opsi)
                    <div class="flex items-start gap-3 rounded-xl border p-3.5 text-sm {{ $opsi->id === $opsiDipilih->id ? 'border-cyan-400 bg-slate-900/95' : ($opsi->adalah_benar ? 'border-emerald-500/35 bg-slate-950/70' : 'border-slate-800 bg-slate-950/50 opacity-75') }}">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-slate-700 bg-slate-900 font-mono text-xs font-bold text-cyan-400">
                            {{ $opsi->label_opsi }}
                        </span>
                        <div class="flex-1">
                            <p class="text-slate-200">{{ $opsi->teks_tindakan }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-xs font-bold {{ $opsi->adalah_benar ? 'text-emerald-400' : 'text-slate-500' }}">
                            {{ $opsi->bobot_skor }} poin
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 pt-2">
                <a href="{{ route('mahasiswa.simulasi.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-950 px-5 py-3 font-mono text-xs text-slate-300 hover:border-slate-500">
                    ← DAFTAR SKENARIO
                </a>

                @if ($skenarioBerikutnya)
                    <a href="{{ route('mahasiswa.simulasi.show', $skenarioBerikutnya->kode_skenario) }}"
                       class="rounded-xl bg-cyan-500 px-6 py-3 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">
                        SKENARIO BERIKUTNYA ({{ $skenarioBerikutnya->kode_skenario }}) →
                    </a>
                @elseif ($semuaSimulasiSelesai)
                    <a href="{{ route('mahasiswa.kab.tampil', 'post_test') }}"
                       class="rounded-xl bg-emerald-500 px-6 py-3 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-emerald-500/20 hover:bg-emerald-400 transition">
                        SEMUA SIMULASI SELESAI — LANJUT POST-TEST KAB →
                    </a>
                @endif
            </div>
        </div>
    @else
        <!-- FORMULIR PENGAMBILAN KEPUTUSAN (1X PERCOBAAN) -->
        <form id="form-simulasi-2d" method="POST" action="{{ route('mahasiswa.simulasi.store', $skenario->kode_skenario) }}"
              class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8 space-y-5">
            @csrf
            <input type="hidden" id="input-durasi-detik" name="durasi_detik" value="5">

            <div>
                <h2 class="font-mono text-base font-bold tracking-wider text-cyan-400">
                    PILIH TINDAKAN RESPON ANDA (DIKUNCI SETELAH DIKIRIM)
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Analisis indikator pada simulasi di atas lalu pilih satu keputusan yang paling tepat.
                </p>
            </div>

            <div class="space-y-3">
                @foreach ($skenario->opsiSimulasi as $opsi)
                    <label class="flex items-start gap-3.5 rounded-xl border border-slate-800 bg-slate-950/90 p-4 cursor-pointer transition hover:border-cyan-400/60 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-500/10">
                        <input type="radio" name="opsi_simulasi_id" value="{{ $opsi->id }}"
                               @checked((int) old('opsi_simulasi_id') === $opsi->id)
                               required
                               class="mt-1 border-slate-600 bg-slate-900 text-cyan-500 focus:ring-cyan-500">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-cyan-500/40 bg-cyan-500/10 font-mono text-xs font-bold text-cyan-400">
                            {{ $opsi->label_opsi }}
                        </span>
                        <span class="text-sm leading-relaxed text-slate-100">{{ $opsi->teks_tindakan }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition cursor-pointer">
                    KUNCI KEPUTUSAN & TAMPILKAN SKOR →
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
