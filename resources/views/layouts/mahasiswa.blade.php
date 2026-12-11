<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($judulHalaman) ? $judulHalaman . ' — SecurLab Mahasiswa' : 'Portal Mahasiswa — SecurLab' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased cyber-grid-bg flex flex-col">
    @php
        $nav = $progresNavigasi ?? [
            'sudah_pre_test' => false,
            'simulasi_selesai' => 0,
            'total_skenario' => 6,
            'semua_simulasi' => false,
            'sudah_post_test' => false,
            'sudah_sus' => false,
        ];
    @endphp

    <header class="sticky top-0 z-30 border-b border-cyan-500/30 bg-slate-950/95 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('mahasiswa.dasbor') }}" class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-cyan-400/50 bg-cyan-500/10 font-mono text-xs font-bold text-cyan-400 shadow-md shadow-cyan-500/20">
                            SL
                        </span>
                        <span class="font-mono text-base font-bold tracking-wider text-slate-100">
                            SECUR<span class="text-cyan-400">LAB</span>
                        </span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1.5 text-xs font-mono">
                        <a href="{{ route('mahasiswa.dasbor') }}"
                           class="rounded-lg px-3 py-2 transition {{ request()->routeIs('mahasiswa.dasbor') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40' : 'text-slate-300 hover:bg-slate-900 hover:text-cyan-300' }}">
                            DASBOR
                        </a>
                        <a href="{{ route('mahasiswa.kab.tampil', 'pre_test') }}"
                           class="rounded-lg px-3 py-2 transition {{ request()->fullUrlIs('*kab/pre_test*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40' : 'text-slate-300 hover:bg-slate-900 hover:text-cyan-300' }}">
                            1. PRE-TEST
                            @if($nav['sudah_pre_test'])
                                <span class="ml-1 text-emerald-400">✓</span>
                            @endif
                        </a>
                        <a href="{{ $nav['sudah_pre_test'] ? route('mahasiswa.modul.index') : '#' }}"
                           @if(!$nav['sudah_pre_test']) aria-disabled="true" title="Selesaikan Pre-Test terlebih dahulu" @endif
                           class="rounded-lg px-3 py-2 transition {{ request()->routeIs('mahasiswa.modul.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40' : ($nav['sudah_pre_test'] ? 'text-slate-300 hover:bg-slate-900 hover:text-cyan-300' : 'text-slate-600 cursor-not-allowed') }}">
                            2. MODUL
                        </a>
                        <a href="{{ $nav['sudah_pre_test'] ? route('mahasiswa.simulasi.index') : '#' }}"
                           @if(!$nav['sudah_pre_test']) aria-disabled="true" title="Selesaikan Pre-Test terlebih dahulu" @endif
                           class="rounded-lg px-3 py-2 transition {{ request()->routeIs('mahasiswa.simulasi.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40' : ($nav['sudah_pre_test'] ? 'text-slate-300 hover:bg-slate-900 hover:text-cyan-300' : 'text-slate-600 cursor-not-allowed') }}">
                            3. SIMULASI ({{ $nav['simulasi_selesai'] }}/{{ $nav['total_skenario'] }})
                        </a>
                        <a href="{{ $nav['semua_simulasi'] ? route('mahasiswa.kab.tampil', 'post_test') : '#' }}"
                           @if(!$nav['semua_simulasi']) aria-disabled="true" title="Selesaikan seluruh simulasi terlebih dahulu" @endif
                           class="rounded-lg px-3 py-2 transition {{ request()->fullUrlIs('*kab/post_test*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40' : ($nav['semua_simulasi'] ? 'text-slate-300 hover:bg-slate-900 hover:text-cyan-300' : 'text-slate-600 cursor-not-allowed') }}">
                            4. POST-TEST
                            @if($nav['sudah_post_test'])
                                <span class="ml-1 text-emerald-400">✓</span>
                            @endif
                        </a>
                        <a href="{{ $nav['sudah_post_test'] ? route('mahasiswa.evaluasi-sus.index') : '#' }}"
                           @if(!$nav['sudah_post_test']) aria-disabled="true" title="Selesaikan Post-Test terlebih dahulu" @endif
                           class="rounded-lg px-3 py-2 transition {{ request()->routeIs('mahasiswa.evaluasi-sus.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40' : ($nav['sudah_post_test'] ? 'text-slate-300 hover:bg-slate-900 hover:text-cyan-300' : 'text-slate-600 cursor-not-allowed') }}">
                            5. SUS
                            @if($nav['sudah_sus'])
                                <span class="ml-1 text-emerald-400">✓</span>
                            @endif
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profil.edit') }}"
                       class="hidden sm:block text-right rounded-lg px-2 py-1 hover:bg-slate-900 transition"
                       title="Kelola Profil & Sandi">
                        <p class="text-xs font-semibold text-slate-200">{{ auth()->user()->nama }}</p>
                        <p class="font-mono text-[11px] text-cyan-400">{{ auth()->user()->nim ?? 'MAHASISWA' }} &bull; PROFIL</p>
                    </a>
                    <form method="POST" action="{{ route('keluar') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 font-mono text-xs text-rose-300 hover:bg-rose-500/20 transition cursor-pointer">
                            KELUAR
                        </button>
                    </form>
                    <button type="button" data-toggle-menu="menu-mobile-mahasiswa" class="md:hidden rounded-lg border border-cyan-500/30 p-2 text-cyan-400">
                        <span class="sr-only">Buka Menu</span>
                        ☰
                    </button>
                </div>
            </div>

            <div id="menu-mobile-mahasiswa" class="hidden border-t border-slate-800 py-3 md:hidden">
                <div class="flex flex-col gap-1.5 font-mono text-xs">
                    <a href="{{ route('mahasiswa.dasbor') }}" class="rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-900">DASBOR PROGRES</a>
                    <a href="{{ route('mahasiswa.kab.tampil', 'pre_test') }}" class="rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-900">TAHAP 1: PRE-TEST KAB</a>
                    @if($nav['sudah_pre_test'])
                        <a href="{{ route('mahasiswa.modul.index') }}" class="rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-900">TAHAP 2: MODUL EDUKASI</a>
                        <a href="{{ route('mahasiswa.simulasi.index') }}" class="rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-900">TAHAP 3: ARENA SIMULASI ({{ $nav['simulasi_selesai'] }}/{{ $nav['total_skenario'] }})</a>
                    @endif
                    @if($nav['semua_simulasi'])
                        <a href="{{ route('mahasiswa.kab.tampil', 'post_test') }}" class="rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-900">TAHAP 4: POST-TEST KAB</a>
                    @endif
                    @if($nav['sudah_post_test'])
                        <a href="{{ route('mahasiswa.evaluasi-sus.index') }}" class="rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-900">TAHAP 5: EVALUASI SUS</a>
                    @endif
                    <a href="{{ route('profil.edit') }}" class="rounded-lg px-3 py-2 text-cyan-300 hover:bg-slate-900">PROFIL SAYA &amp; SANDI</a>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl grow px-4 py-8 sm:px-6 lg:px-8">
        @if (session('berhasil'))
            <div class="mb-6 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('berhasil') }}
            </div>
        @endif

        @if (session('peringatan'))
            <div class="mb-6 rounded-xl border border-amber-400/50 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">
                {{ session('peringatan') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                <p class="font-semibold">Mohon periksa kembali isian Anda:</p>
                <ul class="mt-1 list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('konten')
    </main>

    <footer class="border-t border-slate-800/80 bg-slate-950/90 py-5">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8">
            <span class="font-mono text-slate-400">SECURLAB // PORTAL PEMBELAJARAN KEAMANAN INFORMASI</span>
            <span>UIN Raden Fatah Palembang</span>
        </div>
    </footer>
</body>
</html>
