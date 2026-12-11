<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($judulHalaman) ? $judulHalaman . ' — SecurLab' : 'SecurLab — Edukasi & Simulasi Keamanan Informasi' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#090A0F] text-[#F3F4F6] font-sans antialiased flex flex-col">
    <header class="sticky top-0 z-30 border-b border-white/10 bg-[#090A0F]/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
                <span class="cp-cut-sm flex h-10 w-10 items-center justify-center bg-[#FCEE0A] font-hud text-base font-bold text-[#090A0F]">
                    SL
                </span>
                <div>
                    <span class="block font-hud text-xl font-bold tracking-tight text-[#F3F4F6]">
                        SECUR<span class="text-[#00F0FF]">LAB</span>
                    </span>
                    <span class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Sistem Informasi — UIN Raden Fatah</span>
                </div>
            </a>

            <nav class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->adalahAdmin())
                        <a href="{{ route('admin.dasbor') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2 text-sm">
                            PANEL ADMIN
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.dasbor') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2 text-sm">
                            DASBOR MISI
                        </a>
                    @endif
                @else
                    <a href="{{ route('masuk') }}" class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#12141E] px-4 py-2 font-hud text-sm font-bold uppercase tracking-wider text-[#00F0FF] hover:border-[#00F0FF] transition">
                        MASUK
                    </a>
                    <a href="{{ route('daftar') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2 text-sm">
                        DAFTAR
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Floating Non-Blocking HUD Toast -->
    @if (session('berhasil') || session('peringatan'))
        <div class="fixed top-20 right-4 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0">
            @if (session('berhasil'))
                <div data-hud-toast class="pointer-events-auto flex items-start justify-between gap-3 rounded-sm border border-white/15 border-l-[3px] border-l-[#00E599] bg-[#191C2A] px-4 py-3 shadow-2xl transition duration-200">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#00E599]">// STATUS: BERHASIL</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-[#F3F4F6]">{{ session('berhasil') }}</p>
                    </div>
                    <button type="button" data-toast-close class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6] cursor-pointer">✕</button>
                </div>
            @endif

            @if (session('peringatan'))
                <div data-hud-toast class="pointer-events-auto flex items-start justify-between gap-3 rounded-sm border border-white/15 border-l-[3px] border-l-[#FCEE0A] bg-[#191C2A] px-4 py-3 shadow-2xl transition duration-200">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#FCEE0A]">// PERINGATAN SISTEM</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-[#F3F4F6]">{{ session('peringatan') }}</p>
                    </div>
                    <button type="button" data-toast-close class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6] cursor-pointer">✕</button>
                </div>
            @endif
        </div>
    @endif

    <main class="grow">
        @yield('konten')
    </main>

    <footer class="mt-16 border-t border-white/10 bg-[#090A0F] py-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-center text-xs text-[#9CA3B8] sm:flex-row sm:px-6 lg:px-8 sm:text-left">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#F3F4F6]">SECURLAB v2.0 // EDUKASI &amp; SIMULASI KESADARAN KEAMANAN INFORMASI 2D</p>
                <p class="mt-1">Program Studi Sistem Informasi — Fakultas Sains dan Teknologi, UIN Raden Fatah Palembang</p>
            </div>
            <p class="font-mono text-[11px] tabular-nums text-[#9CA3B8]">&copy; {{ date('Y') }} Tim Riset SecurLab</p>
        </div>
    </footer>
</body>
</html>
