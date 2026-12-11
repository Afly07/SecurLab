<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($judulHalaman) ? $judulHalaman . ' — Admin SecurLab' : 'Panel Admin — SecurLab' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased cyber-grid-bg">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Sidebar Desktop & Mobile -->
        <aside class="w-full border-b border-cyan-500/25 bg-slate-900/95 lg:w-68 lg:shrink-0 lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-5 py-4 lg:py-5">
                <a href="{{ route('admin.dasbor') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-cyan-400/50 bg-cyan-500/10 font-mono text-xs font-bold text-cyan-400 shadow-md shadow-cyan-500/20">
                        SL
                    </span>
                    <div>
                        <span class="block font-mono text-base font-bold tracking-wider text-slate-100">
                            SECUR<span class="text-cyan-400">LAB</span>
                        </span>
                        <span class="block font-mono text-[10px] tracking-widest text-emerald-400">CONTROL CENTER</span>
                    </div>
                </a>
                <button type="button" data-toggle-menu="menu-sidebar-admin" class="rounded-lg border border-cyan-500/30 px-2.5 py-1.5 text-cyan-400 lg:hidden">
                    ☰
                </button>
            </div>

            <nav id="menu-sidebar-admin" class="hidden border-t border-slate-800 px-4 py-4 lg:block lg:border-t-0">
                <p class="px-3 pb-2 font-mono text-[11px] uppercase tracking-wider text-slate-500">Utama</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.dasbor') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.dasbor') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-cyan-400">[01]</span> Dasbor Analitik
                    </a>
                    <a href="{{ route('admin.laporan.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('admin.laporan.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-cyan-400">[02]</span> Laporan & Ekspor
                    </a>
                </div>

                <p class="mt-6 px-3 pb-2 font-mono text-[11px] uppercase tracking-wider text-slate-500">Master Data</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.kategori-ancaman.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.kategori-ancaman.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-slate-500">#</span> Kategori Ancaman
                    </a>
                    <a href="{{ route('admin.modul-edukasi.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.modul-edukasi.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-slate-500">#</span> Modul Edukasi
                    </a>
                    <a href="{{ route('admin.skenario-simulasi.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.skenario-simulasi.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-slate-500">#</span> Skenario Simulasi
                    </a>
                    <a href="{{ route('admin.pertanyaan-kab.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.pertanyaan-kab.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-slate-500">#</span> Pertanyaan KAB
                    </a>
                    <a href="{{ route('admin.mahasiswa.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.mahasiswa.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-cyan-300' }}">
                        <span class="font-mono text-xs text-slate-500">#</span> Data Mahasiswa
                    </a>
                </div>

                <div class="mt-8 border-t border-slate-800 pt-4 px-2">
                    <p class="text-xs font-medium text-slate-200">{{ auth()->user()->nama }}</p>
                    <p class="font-mono text-[11px] text-cyan-400">{{ auth()->user()->email }}</p>
                    <a href="{{ route('profil.edit') }}"
                       class="mt-2.5 block w-full rounded-lg border border-cyan-500/40 bg-cyan-500/10 px-3 py-2 text-center font-mono text-xs text-cyan-300 hover:bg-cyan-500/20 transition">
                        PROFIL SAYA
                    </a>
                    <form method="POST" action="{{ route('keluar') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-2 font-mono text-xs text-rose-300 hover:bg-rose-500/20 transition cursor-pointer">
                            KELUAR SESI
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="border-b border-slate-800/80 bg-slate-950/80 px-6 py-4 backdrop-blur-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="font-mono text-lg font-bold tracking-wider text-slate-100">
                            {{ $judulHalaman ?? 'PANEL ADMINISTRATOR' }}
                        </h1>
                        @isset($subjudulHalaman)
                            <p class="text-xs text-slate-400">{{ $subjudulHalaman }}</p>
                        @endisset
                    </div>
                    <span class="rounded-full border border-emerald-500/40 bg-emerald-500/10 px-3 py-1 font-mono text-[11px] text-emerald-400">
                        ROLE: ADMIN
                    </span>
                </div>
            </header>

            <main class="flex-1 p-6 lg:p-8">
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
                        <p class="font-semibold">Terdapat kesalahan validasi:</p>
                        <ul class="mt-1 list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('konten')
            </main>
        </div>
    </div>
</body>
</html>
