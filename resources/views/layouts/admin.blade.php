<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($judulHalaman) ? $judulHalaman . ' — Admin SecurLab' : 'Panel Admin — SecurLab' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#090A0F] text-[#F3F4F6] font-sans antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Sidebar Control Center (260px, #12141E) -->
        <aside class="w-full border-b border-white/10 bg-[#12141E] lg:w-[260px] lg:shrink-0 lg:border-b-0 lg:border-r flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between px-5 py-4 lg:py-5 border-b border-white/10">
                    <a href="{{ route('admin.dasbor') }}" class="flex items-center gap-3">
                        <span class="cp-cut-sm flex h-9 w-9 items-center justify-center bg-[#FCEE0A] font-hud text-sm font-bold text-[#090A0F]">
                            SL
                        </span>
                        <div>
                            <span class="block font-hud text-lg font-bold tracking-tight text-[#F3F4F6]">
                                SECUR<span class="text-[#00F0FF]">LAB</span>
                            </span>
                            <span class="block font-mono text-[10px] uppercase tracking-widest text-[#00E599]">CONTROL CENTER</span>
                        </div>
                    </a>
                    <button type="button" data-toggle-menu="menu-sidebar-admin" class="min-h-[44px] min-w-[44px] rounded-sm border border-white/15 bg-[#090A0F] px-2.5 py-1.5 text-[#00F0FF] lg:hidden">
                        ☰
                    </button>
                </div>

                <nav id="menu-sidebar-admin" class="hidden px-3 py-4 lg:block">
                    <p class="px-3 pb-2 font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Analitik Utama</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dasbor') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.dasbor') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#00F0FF]">01</span> Dasbor Analitik
                        </a>
                        <a href="{{ route('admin.laporan.index') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.laporan.*') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#00F0FF]">02</span> Laporan &amp; Ekspor
                        </a>
                    </div>

                    <p class="mt-6 px-3 pb-2 font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Master Data</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.kategori-ancaman.index') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.kategori-ancaman.*') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#9CA3B8]">#</span> Kategori Ancaman
                        </a>
                        <a href="{{ route('admin.modul-edukasi.index') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.modul-edukasi.*') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#9CA3B8]">#</span> Modul Edukasi
                        </a>
                        <a href="{{ route('admin.skenario-simulasi.index') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.skenario-simulasi.*') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#9CA3B8]">#</span> Skenario Simulasi
                        </a>
                        <a href="{{ route('admin.pertanyaan-kab.index') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.pertanyaan-kab.*') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#9CA3B8]">#</span> Pertanyaan KAB
                        </a>
                        <a href="{{ route('admin.mahasiswa.index') }}"
                           class="flex min-h-[44px] items-center gap-2.5 rounded-sm px-3 text-sm transition {{ request()->routeIs('admin.mahasiswa.*') ? 'border-l-[3px] border-[#FCEE0A] bg-[#191C2A] text-[#F3F4F6] font-semibold' : 'text-[#9CA3B8] hover:bg-[#191C2A]/60 hover:text-[#F3F4F6]' }}">
                            <span class="font-mono text-xs text-[#9CA3B8]">#</span> Data Mahasiswa
                        </a>
                    </div>

                    <div class="mt-8 border-t border-white/10 pt-4 px-2">
                        <p class="text-xs font-semibold text-[#F3F4F6]">{{ auth()->user()->nama }}</p>
                        <p class="font-mono text-[11px] truncate text-[#00F0FF]">{{ auth()->user()->email }}</p>
                        <a href="{{ route('profil.edit') }}"
                           class="mt-3 flex min-h-[44px] w-full items-center justify-center rounded-sm border px-3 py-2 font-mono text-xs font-bold uppercase tracking-wider transition {{ request()->routeIs('profil.*') ? 'border-[#FCEE0A] bg-[#191C2A] text-[#FCEE0A]' : 'border-white/15 bg-[#090A0F] text-[#00F0FF] hover:border-[#00F0FF]' }}">
                            PROFIL SAYA
                        </a>
                        <form method="POST" action="{{ route('keluar') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="min-h-[44px] w-full rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-3 py-2 font-mono text-xs font-bold uppercase tracking-wider text-[#FF003C] hover:bg-[#FF003C]/20 transition cursor-pointer">
                                KELUAR SESI
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="border-b border-white/10 bg-[#090A0F] px-6 py-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="font-hud text-2xl font-bold tracking-tight text-[#F3F4F6]">
                            {{ $judulHalaman ?? 'PANEL ADMINISTRATOR' }}
                        </h1>
                        @isset($subjudulHalaman)
                            <p class="text-xs text-[#9CA3B8]">{{ $subjudulHalaman }}</p>
                        @endisset
                    </div>
                    <span class="rounded-sm border border-[#00E599]/40 bg-[#00E599]/10 px-3 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00E599]">
                        ACCESS: ADMIN
                    </span>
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

            <main class="flex-1 p-6 lg:p-8">
                @yield('konten')
            </main>
        </div>
    </div>
</body>
</html>
