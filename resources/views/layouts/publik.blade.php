<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($judulHalaman) ? $judulHalaman . ' — SecurLab' : 'SecurLab — Edukasi & Simulasi Keamanan Informasi' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased cyber-grid-bg flex flex-col">
    <header class="sticky top-0 z-30 border-b border-cyan-500/25 bg-slate-950/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-cyan-400/50 bg-cyan-500/10 font-mono text-sm font-bold text-cyan-400 shadow-lg shadow-cyan-500/20 group-hover:border-cyan-300">
                    SL
                </span>
                <div>
                    <span class="block font-mono text-lg font-bold tracking-wider text-slate-100">
                        SECUR<span class="text-cyan-400">LAB</span>
                    </span>
                    <span class="block text-xs text-slate-400">FST UIN Raden Fatah Palembang</span>
                </div>
            </a>

            <nav class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->adalahAdmin())
                        <a href="{{ route('admin.dasbor') }}" class="rounded-lg bg-cyan-500 px-4 py-2 font-mono text-xs font-semibold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">
                            PANEL ADMIN
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.dasbor') }}" class="rounded-lg bg-cyan-500 px-4 py-2 font-mono text-xs font-semibold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">
                            DASBOR SAYA
                        </a>
                    @endif
                @else
                    <a href="{{ route('masuk') }}" class="rounded-lg border border-cyan-500/40 bg-slate-900/80 px-4 py-2 font-mono text-xs font-semibold tracking-wider text-cyan-400 hover:border-cyan-400 hover:bg-slate-800 transition">
                        MASUK
                    </a>
                    <a href="{{ route('daftar') }}" class="rounded-lg bg-cyan-500 px-4 py-2 font-mono text-xs font-semibold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">
                        DAFTAR
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="grow">
        @if (session('berhasil'))
            <div class="mx-auto mt-6 max-w-4xl px-4 sm:px-6">
                <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                    {{ session('berhasil') }}
                </div>
            </div>
        @endif

        @if (session('peringatan'))
            <div class="mx-auto mt-6 max-w-4xl px-4 sm:px-6">
                <div class="rounded-xl border border-amber-400/50 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">
                    {{ session('peringatan') }}
                </div>
            </div>
        @endif

        @yield('konten')
    </main>

    <footer class="mt-16 border-t border-slate-800/80 bg-slate-950/90 py-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-center text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8 sm:text-left">
            <div>
                <p class="font-mono text-slate-300">SECURLAB // PLATFORM EDUKASI & SIMULASI KEAMANAN INFORMASI 2D</p>
                <p class="mt-1">Program Studi Sistem Informasi — Fakultas Sains dan Teknologi, UIN Raden Fatah Palembang</p>
            </div>
            <p class="font-mono text-slate-500">&copy; {{ date('Y') }} Tim Pengembang SecurLab</p>
        </div>
    </footer>
</body>
</html>
