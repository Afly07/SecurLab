@extends('layouts.mahasiswa', ['judulHalaman' => 'Tahap 2 — Modul Edukasi'])

@section('konten')
<div class="space-y-6">
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="font-mono text-xs tracking-wider text-cyan-400">// TAHAP 2 — MICRO-LEARNING</span>
                <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">MODUL EDUKASI KEAMANAN INFORMASI</h1>
                <p class="mt-1 text-sm text-slate-400">Pelajari materi ringkas 3–5 menit sebelum menguji ketangkasan Anda di Arena Simulasi 2D.</p>
            </div>

            <a href="{{ route('mahasiswa.simulasi.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-cyan-500 px-5 py-3 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">
                MASUK ARENA SIMULASI 2D →
            </a>
        </div>

        <!-- Pencarian & Filter Pilar -->
        <form method="GET" action="{{ route('mahasiswa.modul.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" name="cari" value="{{ $kataKunci }}"
                   placeholder="Cari kata kunci materi (misal: OTP, .apk, HTTPS, KTM)..."
                   class="grow rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">

            <select name="kategori" class="rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                <option value="">Semua Pilar Ancaman</option>
                @foreach ($daftarKategori as $kat)
                    <option value="{{ $kat->kode_kategori }}" @selected($kodeKategori === $kat->kode_kategori)>
                        {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="rounded-xl border border-cyan-500/40 bg-cyan-500/15 px-5 py-2.5 font-mono text-xs font-bold tracking-wider text-cyan-300 hover:bg-cyan-500/25 transition cursor-pointer">
                FILTER
            </button>

            @if ($kataKunci !== '' || $kodeKategori !== '')
                <a href="{{ route('mahasiswa.modul.index') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-center font-mono text-xs text-slate-400 hover:text-slate-200">
                    RESET
                </a>
            @endif
        </form>
    </div>

    @if ($daftarModul->isEmpty())
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-10 text-center">
            <p class="font-mono text-sm text-slate-400">Tidak ada modul edukasi yang cocok dengan kriteria pencarian.</p>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($daftarModul as $modul)
                <article class="flex flex-col justify-between rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 shadow-lg shadow-cyan-500/5 hover:border-cyan-400/60 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-1 font-mono text-xs font-bold tracking-wider text-cyan-400">
                                {{ $modul->kategoriAncaman?->kode_kategori }}
                            </span>
                            <span class="font-mono text-xs text-emerald-400">~{{ $modul->estimasi_menit }} MENIT BACA</span>
                        </div>

                        <h2 class="mt-4 font-mono text-lg font-bold leading-snug text-slate-100">
                            {{ $modul->judul_modul }}
                        </h2>

                        <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                            {{ $modul->ringkasan }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-800">
                        <a href="{{ route('mahasiswa.modul.show', $modul->slug) }}"
                           class="inline-flex w-full items-center justify-center rounded-xl border border-cyan-500/40 bg-cyan-500/10 px-4 py-2.5 font-mono text-xs font-bold tracking-wider text-cyan-300 hover:bg-cyan-500 hover:text-slate-950 transition">
                            BACA MATERI LENGKAP →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
