@extends('layouts.publik', ['judulHalaman' => 'Beranda'])

@section('konten')
<!-- Hero Asimetris 2 Kolom (Grid latar lembut hanya di hero beranda) -->
<section class="cp-hero-backdrop border-b border-white/10 py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <!-- Kolom Kiri (7 kolom) -->
            <div class="lg:col-span-7 cp-reveal">
                <span class="inline-flex items-center gap-2 rounded-sm border border-[#00F0FF]/40 bg-[#12141E] px-3 py-1 font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">
                    <span class="h-1.5 w-1.5 bg-[#FCEE0A]"></span>
                    NIGHT CITY CLEAN HUD // CYBERSECURITY SANDBOX 2D
                </span>

                <h1 class="mt-5 font-hud text-4xl font-bold tracking-tight text-[#F3F4F6] sm:text-5xl lg:text-6xl leading-[1.05]">
                    PERTAHANAN SIBER &amp; KESADARAN DIGITAL <span class="text-[#FCEE0A]">MAHASISWA</span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-[#9CA3B8]">
                    SecurLab menggabungkan modul <em class="text-[#F3F4F6] not-italic font-medium">micro-learning</em> berbasis riset empiris dengan arena simulasi keputusan 2D untuk menutup celah antara pengetahuan dan tindakan nyata menghadapi serangan kata sandi, <em class="text-[#F3F4F6] not-italic font-medium">phishing</em> SIMAK, serta kebocoran privasi digital.
                    Dirancang khusus bagi sivitas mahasiswa Program Studi Sistem Informasi UIN Raden Fatah Palembang.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ auth()->user()->adalahAdmin() ? route('admin.dasbor') : route('mahasiswa.dasbor') }}"
                           class="cp-btn-primary inline-flex min-h-[48px] items-center px-7 py-3 text-base">
                            LANJUTKAN MISI EDUKASI →
                        </a>
                    @else
                        <a href="{{ route('daftar') }}"
                           class="cp-btn-primary inline-flex min-h-[48px] items-center px-7 py-3 text-base">
                            MULAI MISI EDUKASI →
                        </a>
                        <a href="{{ route('masuk') }}"
                           class="inline-flex min-h-[48px] items-center rounded-sm border border-white/15 bg-[#12141E] px-6 py-3 font-hud text-base font-bold uppercase tracking-wider text-[#00F0FF] hover:border-[#00F0FF] transition">
                            MASUK
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Kolom Kanan: Interactive Threat Preview Widget (5 kolom) -->
            <div class="lg:col-span-5">
                <div data-threat-preview class="cp-panel cp-cut-md p-5 sm:p-6">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                            // SIMULATOR INTERAKTIF CEPAT
                        </span>
                        <span class="font-mono text-[10px] uppercase text-[#9CA3B8]">LIVE DEMO</span>
                    </div>

                    <!-- 3 Tab Navigasi -->
                    <div class="mt-3 grid grid-cols-3 border-b border-white/10 font-mono text-[11px]">
                        <button type="button" data-preview-tab="url"
                                class="min-h-[44px] border-b-2 border-[#FCEE0A] bg-[#191C2A] px-2 font-bold text-[#FCEE0A] transition cursor-pointer">
                            Cek URL SIMAK
                        </button>
                        <button type="button" data-preview-tab="sandi"
                                class="min-h-[44px] border-b-2 border-transparent px-2 font-bold text-[#9CA3B8] hover:text-[#F3F4F6] transition cursor-pointer">
                            Uji Sandi Cepat
                        </button>
                        <button type="button" data-preview-tab="izin"
                                class="min-h-[44px] border-b-2 border-transparent px-2 font-bold text-[#9CA3B8] hover:text-[#F3F4F6] transition cursor-pointer">
                            Audit Izin App
                        </button>
                    </div>

                    <!-- Pane 1: Cek URL SIMAK -->
                    <div data-preview-pane="url" class="mt-4 space-y-2.5">
                        <p class="text-xs text-[#9CA3B8]">Klik salah satu tautan di bawah untuk membedah keaslian domain kampus:</p>
                        <button type="button"
                                data-sample-url
                                data-sample-status="bahaya"
                                data-sample-note="Domain utama .xyz (bukan radenfatah.ac.id) walau memakai HTTPS!"
                                class="flex min-h-[44px] w-full items-center justify-between rounded-sm border border-white/10 bg-[#090A0F] px-3 py-2 text-left font-mono text-xs text-[#F3F4F6] hover:border-[#00F0FF] transition cursor-pointer">
                            <span>🔒 https://simak-radenfatah.xyz/login</span>
                            <span class="text-[10px] text-[#00F0FF]">UJI →</span>
                        </button>
                        <button type="button"
                                data-sample-url
                                data-sample-status="aman"
                                data-sample-note="Subdomain resmi berada di bawah domain akademik radenfatah.ac.id."
                                class="flex min-h-[44px] w-full items-center justify-between rounded-sm border border-white/10 bg-[#090A0F] px-3 py-2 text-left font-mono text-xs text-[#F3F4F6] hover:border-[#00F0FF] transition cursor-pointer">
                            <span>🔒 https://simak.radenfatah.ac.id</span>
                            <span class="text-[10px] text-[#00F0FF]">UJI →</span>
                        </button>
                        <button type="button"
                                data-sample-url
                                data-sample-status="bahaya"
                                data-sample-note="Hosting gratis .web.app yang menyamar dengan subdomain elearning.radenfatah."
                                class="flex min-h-[44px] w-full items-center justify-between rounded-sm border border-white/10 bg-[#090A0F] px-3 py-2 text-left font-mono text-xs text-[#F3F4F6] hover:border-[#00F0FF] transition cursor-pointer">
                            <span>🔒 https://elearning.radenfatah.web.app</span>
                            <span class="text-[10px] text-[#00F0FF]">UJI →</span>
                        </button>
                        <div data-url-verdict class="mt-3 rounded-sm border border-white/10 bg-[#090A0F] p-3 font-mono text-xs text-[#9CA3B8]">
                            Pilih salah satu URL di atas untuk melihat hasil inspeksi domain.
                        </div>
                    </div>

                    <!-- Pane 2: Uji Sandi Cepat -->
                    <div data-preview-pane="sandi" class="mt-4 hidden space-y-3">
                        <p class="text-xs text-[#9CA3B8]">Uji ketahanan pola sandi tanpa dikirim ke server:</p>
                        <input type="text" data-hero-password autocomplete="off"
                               placeholder="Coba ketik NIM, nama2005, atau passphrase..."
                               class="min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2 font-mono text-xs text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                        <p data-hero-password-out class="font-mono text-xs text-[#9CA3B8]">
                            Ketik contoh sandi untuk melihat estimasi waktu bobol...
                        </p>
                    </div>

                    <!-- Pane 3: Audit Izin Aplikasi -->
                    <div data-preview-pane="izin" class="mt-4 hidden space-y-2.5">
                        <p class="text-xs text-[#9CA3B8]">Aplikasi <strong class="text-[#F3F4F6]">Filter Foto Kampus</strong> meminta izin berikut. Matikan yang berbahaya:</p>
                        <label class="flex min-h-[44px] items-center justify-between rounded-sm border border-white/10 bg-[#090A0F] px-3 text-xs text-[#F3F4F6] cursor-pointer">
                            <span>Galeri Foto &amp; Kamera</span>
                            <input type="checkbox" data-hero-perm="safe" checked class="h-4 w-4 accent-[#00E599]">
                        </label>
                        <label class="flex min-h-[44px] items-center justify-between rounded-sm border border-white/10 bg-[#090A0F] px-3 text-xs text-[#F3F4F6] cursor-pointer">
                            <span>Baca SMS &amp; Kode OTP</span>
                            <input type="checkbox" data-hero-perm="danger" checked class="h-4 w-4 accent-[#FF003C]">
                        </label>
                        <label class="flex min-h-[44px] items-center justify-between rounded-sm border border-white/10 bg-[#090A0F] px-3 text-xs text-[#F3F4F6] cursor-pointer">
                            <span>Seluruh Daftar Kontak</span>
                            <input type="checkbox" data-hero-perm="danger" checked class="h-4 w-4 accent-[#FF003C]">
                        </label>
                        <div data-hero-perm-out class="mt-3 rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 p-2.5 font-mono text-xs text-[#FF003C]">
                            ✕ BERISIKO: 2 izin sensitif (SMS/Kontak) aktif pada aplikasi edit foto!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Pilar Ancaman & Horizontal Mission Stepper -->
<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-14">
        <div>
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-4">
                <div>
                    <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// CAKUPAN KURIKULUM RISET</span>
                    <h2 class="mt-1 font-hud text-2xl sm:text-3xl font-bold tracking-tight text-[#F3F4F6]">3 PILAR ANCAMAN SIBER KAMPUS</h2>
                </div>
                <p class="font-mono text-xs tabular-nums text-[#9CA3B8]">
                    {{ $jumlahModul }} MODUL RISET &bull; {{ $jumlahSkenario }} SKENARIO SANDBOX 2D
                </p>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($daftarKategori as $kategori)
                    <div class="cp-panel cp-panel-interactive rounded-sm border-l-[3px] border-l-[#00F0FF] p-6">
                        <div class="flex items-center justify-between">
                            <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                                {{ $kategori->kode_kategori }}
                            </span>
                            <span class="font-mono text-xs tabular-nums text-[#9CA3B8]">0{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="mt-4 font-hud text-xl font-bold tracking-tight text-[#F3F4F6]">
                            {{ $kategori->nama_kategori }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#9CA3B8]">
                            {{ $kategori->deskripsi }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Horizontal Mission Stepper 01 - 05 -->
        <div>
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#FCEE0A]">// PROTOKOL EVALUASI SEKUENSIAL</span>
            <h2 class="mt-1 font-hud text-2xl font-bold tracking-tight text-[#F3F4F6]">5 TAHAP MISI PEMBELAJARAN</h2>

            @php
                $daftarTahap = [
                    ['no' => '01', 'judul' => 'Pre-Test KAB', 'ket' => 'Pemetaan awal 15 butir skala Likert'],
                    ['no' => '02', 'judul' => 'Modul Riset', 'ket' => 'Bacaan ilmiah 4–5 menit + Micro-Check'],
                    ['no' => '03', 'judul' => 'Arena Sandbox 2D', 'ket' => '6 skenario interaktif (1x kunci)'],
                    ['no' => '04', 'judul' => 'Post-Test KAB', 'ket' => 'Evaluasi peningkatan kesadaran'],
                    ['no' => '05', 'judul' => 'Evaluasi SUS', 'ket' => 'Skor kegunaan & rapor Knowing-Doing Gap'],
                ];
            @endphp

            <div class="mt-6 grid gap-4 md:grid-cols-5">
                @foreach ($daftarTahap as $item)
                    <div class="relative cp-panel rounded-sm p-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-[#191C2A] border border-[#FCEE0A]/40 font-mono text-xs font-bold tabular-nums text-[#FCEE0A]">
                                {{ $item['no'] }}
                            </span>
                            @if (! $loop->last)
                                <div class="hidden md:block h-[1px] flex-1 bg-white/15"></div>
                            @endif
                        </div>
                        <h3 class="mt-3 font-hud text-lg font-bold text-[#F3F4F6]">{{ $item['judul'] }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#9CA3B8]">{{ $item['ket'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
