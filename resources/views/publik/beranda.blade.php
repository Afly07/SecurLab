@extends('layouts.publik', ['judulHalaman' => 'Beranda'])

@section('konten')
<section class="relative overflow-hidden py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-cyan-500/40 bg-cyan-500/10 px-4 py-1.5 font-mono text-xs text-cyan-300">
                <span class="h-2 w-2 rounded-full bg-cyan-400"></span>
                CYBERSECURITY AWARENESS SANDBOX 2D
            </span>

            <h1 class="mt-6 font-mono text-3xl font-extrabold tracking-wider text-slate-100 sm:text-5xl">
                UJI KESADARAN & PERTAHANAN <span class="text-cyan-400">DIGITAL MAHASISWA</span>
            </h1>

            <p class="mt-5 text-base leading-relaxed text-slate-400 sm:text-lg">
                <strong class="text-slate-200">SecurLab</strong> adalah ruang belajar <em>micro-learning</em> dan arena simulasi interaktif 2D untuk mengasah pengetahuan, sikap, dan perilaku aman menghadapi ancaman siber di lingkungan akademik kampus.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                @auth
                    <a href="{{ auth()->user()->adalahAdmin() ? route('admin.dasbor') : route('mahasiswa.dasbor') }}"
                       class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-sm font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/25 hover:bg-cyan-400 transition">
                        LANJUTKAN KE DASBOR →
                    </a>
                @else
                    <a href="{{ route('daftar') }}"
                       class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-sm font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/25 hover:bg-cyan-400 transition">
                        MULAI SIMULASI SEKARANG →
                    </a>
                    <a href="{{ route('masuk') }}"
                       class="rounded-xl border border-cyan-500/40 bg-slate-900/90 px-6 py-3.5 font-mono text-sm font-semibold tracking-wider text-cyan-300 hover:border-cyan-400 hover:bg-slate-800 transition">
                        MASUK AKUN KAMPUS
                    </a>
                @endauth
            </div>
        </div>

        <!-- 3 Pilar Ancaman -->
        <div class="mt-18">
            <div class="text-center">
                <h2 class="font-mono text-xl font-bold tracking-wider text-slate-100">3 PILAR ANCAMAN UTAMA</h2>
                <p class="mt-1 text-sm text-slate-400">{{ $jumlahModul }} Modul Micro-Learning & {{ $jumlahSkenario }} Skenario Sandbox Interaktif</p>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($daftarKategori as $kategori)
                    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 shadow-lg shadow-cyan-500/5">
                        <div class="flex items-center justify-between">
                            <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-1 font-mono text-xs font-bold tracking-wider text-cyan-400">
                                {{ $kategori->kode_kategori }}
                            </span>
                            <span class="font-mono text-xs text-slate-500">PILAR 0{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="mt-4 font-mono text-base font-bold tracking-wide text-slate-100">
                            {{ $kategori->nama_kategori }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">
                            {{ $kategori->deskripsi }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Alur 5 Tahap -->
        <div class="mt-16 rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8">
            <h2 class="font-mono text-lg font-bold tracking-wider text-cyan-400">ALUR TERPANDU 5 TAHAP MAHASISWA</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-5">
                @php
                    $daftarTahap = [
                        ['kode' => 'T-01', 'judul' => 'Pre-Test KAB', 'ket' => 'Pemetaan awal 15 butir skala Likert'],
                        ['kode' => 'T-02', 'judul' => 'Modul Edukasi', 'ket' => 'Bacaan ringkas 3–5 menit per pilar'],
                        ['kode' => 'T-03', 'judul' => 'Simulasi 2D', 'ket' => '6 skenario kasus nyata kampus'],
                        ['kode' => 'T-04', 'judul' => 'Post-Test KAB', 'ket' => 'Evaluasi peningkatan kesadaran'],
                        ['kode' => 'T-05', 'judul' => 'Evaluasi SUS', 'ket' => 'Penilaian kegunaan & rapor akhir'],
                    ];
                @endphp
                @foreach ($daftarTahap as $item)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-4">
                        <span class="font-mono text-xs font-bold text-emerald-400">{{ $item['kode'] }}</span>
                        <h3 class="mt-1 font-mono text-sm font-semibold text-slate-100">{{ $item['judul'] }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">{{ $item['ket'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
