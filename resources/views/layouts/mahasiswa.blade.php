<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($judulHalaman) ? $judulHalaman . ' — SecurLab Mahasiswa' : 'Portal Mahasiswa — SecurLab' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#090A0F] text-[#F3F4F6] font-sans antialiased flex flex-col">
    @php
        $nav = $progresNavigasi ?? [
            'sudah_pre_test' => false,
            'simulasi_selesai' => 0,
            'total_skenario' => 6,
            'semua_simulasi' => false,
            'sudah_post_test' => false,
            'sudah_sus' => false,
        ];

        if ($nav['sudah_sus']) {
            $persenHud = 100;
        } elseif ($nav['sudah_post_test']) {
            $persenHud = 80;
        } elseif ($nav['semua_simulasi']) {
            $persenHud = 60;
        } elseif ($nav['sudah_pre_test']) {
            $rasioSim = $nav['total_skenario'] > 0 ? ($nav['simulasi_selesai'] / $nav['total_skenario']) : 0;
            $persenHud = 20 + (int) round($rasioSim * 40);
        } else {
            $persenHud = 0;
        }
    @endphp

    <header class="sticky top-0 z-30 border-b border-white/10 bg-[#090A0F]/95 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <a href="{{ route('mahasiswa.dasbor') }}" class="flex items-center gap-2.5">
                        <span class="cp-cut-sm flex h-9 w-9 items-center justify-center bg-[#FCEE0A] font-hud text-sm font-bold text-[#090A0F]">
                            SL
                        </span>
                        <span class="font-hud text-lg font-bold tracking-tight text-[#F3F4F6]">
                            SECUR<span class="text-[#00F0FF]">LAB</span>
                        </span>
                    </a>

                    <nav class="hidden lg:flex items-center gap-1 font-mono text-[11px] uppercase tracking-wider">
                        <a href="{{ route('mahasiswa.dasbor') }}"
                           class="inline-flex min-h-[44px] items-center border-b-2 px-3 transition {{ request()->routeIs('mahasiswa.dasbor') ? 'border-[#FCEE0A] text-[#FCEE0A] font-bold' : 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' }}">
                            DASBOR
                        </a>
                        <a href="{{ route('mahasiswa.kab.tampil', 'pre_test') }}"
                           class="inline-flex min-h-[44px] items-center border-b-2 px-3 transition {{ request()->fullUrlIs('*kab/pre_test*') ? 'border-[#FCEE0A] text-[#FCEE0A] font-bold' : 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' }}">
                            01. PRE-TEST
                            @if($nav['sudah_pre_test'])
                                <span class="ml-1 text-[#00E599]">✓</span>
                            @endif
                        </a>
                        <a href="{{ $nav['sudah_pre_test'] ? route('mahasiswa.modul.index') : '#' }}"
                           @if(!$nav['sudah_pre_test']) aria-disabled="true" title="Selesaikan Pre-Test terlebih dahulu" @endif
                           class="inline-flex min-h-[44px] items-center border-b-2 px-3 transition {{ request()->routeIs('mahasiswa.modul.*') ? 'border-[#FCEE0A] text-[#FCEE0A] font-bold' : ($nav['sudah_pre_test'] ? 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' : 'border-transparent text-white/25 cursor-not-allowed') }}">
                            02. MODUL
                        </a>
                        <a href="{{ $nav['sudah_pre_test'] ? route('mahasiswa.simulasi.index') : '#' }}"
                           @if(!$nav['sudah_pre_test']) aria-disabled="true" title="Selesaikan Pre-Test terlebih dahulu" @endif
                           class="inline-flex min-h-[44px] items-center border-b-2 px-3 tabular-nums transition {{ request()->routeIs('mahasiswa.simulasi.*') ? 'border-[#FCEE0A] text-[#FCEE0A] font-bold' : ($nav['sudah_pre_test'] ? 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' : 'border-transparent text-white/25 cursor-not-allowed') }}">
                            03. SIMULASI ({{ $nav['simulasi_selesai'] }}/{{ $nav['total_skenario'] }})
                        </a>
                        <a href="{{ $nav['semua_simulasi'] ? route('mahasiswa.kab.tampil', 'post_test') : '#' }}"
                           @if(!$nav['semua_simulasi']) aria-disabled="true" title="Selesaikan seluruh simulasi terlebih dahulu" @endif
                           class="inline-flex min-h-[44px] items-center border-b-2 px-3 transition {{ request()->fullUrlIs('*kab/post_test*') ? 'border-[#FCEE0A] text-[#FCEE0A] font-bold' : ($nav['semua_simulasi'] ? 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' : 'border-transparent text-white/25 cursor-not-allowed') }}">
                            04. POST-TEST
                            @if($nav['sudah_post_test'])
                                <span class="ml-1 text-[#00E599]">✓</span>
                            @endif
                        </a>
                        <a href="{{ $nav['sudah_post_test'] ? route('mahasiswa.evaluasi-sus.index') : '#' }}"
                           @if(!$nav['sudah_post_test']) aria-disabled="true" title="Selesaikan Post-Test terlebih dahulu" @endif
                           class="inline-flex min-h-[44px] items-center border-b-2 px-3 transition {{ request()->routeIs('mahasiswa.evaluasi-sus.*') ? 'border-[#FCEE0A] text-[#FCEE0A] font-bold' : ($nav['sudah_post_test'] ? 'border-transparent text-[#9CA3B8] hover:text-[#F3F4F6]' : 'border-transparent text-white/25 cursor-not-allowed') }}">
                            05. SUS
                            @if($nav['sudah_sus'])
                                <span class="ml-1 text-[#00E599]">✓</span>
                            @endif
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profil.edit') }}"
                       class="hidden sm:flex min-h-[44px] flex-col justify-center rounded-sm border border-transparent px-2.5 text-right hover:border-white/10 hover:bg-[#12141E] transition"
                       title="Kelola Profil & Ganti Sandi">
                        <span class="text-xs font-semibold text-[#F3F4F6]">{{ auth()->user()->nama }}</span>
                        <span class="font-mono text-[11px] tabular-nums text-[#00F0FF]">{{ auth()->user()->nim ?? 'MAHASISWA' }} &bull; PROFIL</span>
                    </a>
                    <form method="POST" action="{{ route('keluar') }}">
                        @csrf
                        <button type="submit" class="min-h-[44px] rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-3.5 py-2 font-mono text-[11px] font-bold uppercase tracking-wider text-[#FF003C] hover:bg-[#FF003C]/20 transition cursor-pointer">
                            KELUAR
                        </button>
                    </form>
                    <button type="button" data-toggle-menu="menu-mobile-mahasiswa" class="lg:hidden min-h-[44px] min-w-[44px] rounded-sm border border-white/15 bg-[#12141E] p-2 text-[#00F0FF]">
                        <span class="sr-only">Buka Menu</span>
                        ☰
                    </button>
                </div>
            </div>

            <div id="menu-mobile-mahasiswa" class="hidden border-t border-white/10 py-3 lg:hidden">
                <div class="flex flex-col gap-1 font-mono text-xs">
                    <a href="{{ route('mahasiswa.dasbor') }}" class="min-h-[44px] flex items-center rounded-sm px-3 text-[#F3F4F6] hover:bg-[#12141E]">DASBOR PROGRES</a>
                    <a href="{{ route('mahasiswa.kab.tampil', 'pre_test') }}" class="min-h-[44px] flex items-center rounded-sm px-3 text-[#F3F4F6] hover:bg-[#12141E]">TAHAP 01: PRE-TEST KAB</a>
                    @if($nav['sudah_pre_test'])
                        <a href="{{ route('mahasiswa.modul.index') }}" class="min-h-[44px] flex items-center rounded-sm px-3 text-[#F3F4F6] hover:bg-[#12141E]">TAHAP 02: MODUL EDUKASI</a>
                        <a href="{{ route('mahasiswa.simulasi.index') }}" class="min-h-[44px] flex items-center rounded-sm px-3 tabular-nums text-[#F3F4F6] hover:bg-[#12141E]">TAHAP 03: ARENA SIMULASI ({{ $nav['simulasi_selesai'] }}/{{ $nav['total_skenario'] }})</a>
                    @endif
                    @if($nav['semua_simulasi'])
                        <a href="{{ route('mahasiswa.kab.tampil', 'post_test') }}" class="min-h-[44px] flex items-center rounded-sm px-3 text-[#F3F4F6] hover:bg-[#12141E]">TAHAP 04: POST-TEST KAB</a>
                    @endif
                    @if($nav['sudah_post_test'])
                        <a href="{{ route('mahasiswa.evaluasi-sus.index') }}" class="min-h-[44px] flex items-center rounded-sm px-3 text-[#F3F4F6] hover:bg-[#12141E]">TAHAP 05: EVALUASI SUS</a>
                    @endif
                    <a href="{{ route('profil.edit') }}" class="min-h-[44px] flex items-center rounded-sm px-3 text-[#00F0FF] hover:bg-[#12141E]">PROFIL SAYA &amp; GANTI SANDI</a>
                </div>
            </div>
        </div>

        <!-- HUD Progress Rail 2px #FCEE0A -->
        <div class="h-[2px] w-full bg-white/5" title="Progres Misi: {{ $persenHud }}%">
            <div class="h-[2px] bg-[#FCEE0A] transition-all duration-300" style="width: {{ $persenHud }}%"></div>
        </div>
    </header>

    <!-- Floating Non-Blocking HUD Toast -->
    @if (session('berhasil') || session('peringatan') || $errors->any())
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

            @if ($errors->any())
                <div data-hud-toast data-auto-dismiss="false" class="pointer-events-auto flex items-start justify-between gap-3 rounded-sm border border-white/15 border-l-[3px] border-l-[#FF003C] bg-[#191C2A] px-4 py-3 shadow-2xl transition duration-200">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#FF003C]">// VALIDASI GAGAL</p>
                        <ul class="mt-1 list-disc pl-4 text-xs text-[#F3F4F6] space-y-0.5">
                            @foreach ($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" data-toast-close class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6] cursor-pointer">✕</button>
                </div>
            @endif
        </div>
    @endif

    <main class="mx-auto w-full max-w-7xl grow px-4 py-8 sm:px-6 lg:px-8">
        @yield('konten')
    </main>

    <footer class="border-t border-white/10 bg-[#090A0F] py-5">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-[#9CA3B8] sm:flex-row sm:px-6 lg:px-8">
            <span class="font-mono text-[11px] uppercase tracking-wider">SECURLAB v2.0 // PORTAL RISET KEAMANAN INFORMASI</span>
            <span>Prodi Sistem Informasi — FST UIN Raden Fatah Palembang</span>
        </div>
    </footer>
</body>
</html>
