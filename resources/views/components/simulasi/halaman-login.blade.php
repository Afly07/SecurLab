@props(['skenario'])

<div data-sandbox-root class="overflow-hidden rounded-sm border border-white/10 bg-[#12141E]">
    <!-- Bilah Browser Tiruan + URL Inspector -->
    <div class="border-b border-white/10 bg-[#191C2A] px-4 py-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-1 items-center gap-2 min-w-[240px]">
                <span class="h-2.5 w-2.5 rounded-full bg-[#FF003C]"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-[#FCEE0A]"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-[#00E599]"></span>

                <button type="button"
                        data-url-inspector
                        data-inspect-raw="{{ $skenario->url_tiruan ?? 'https://simak-radenfatah.xyz/auth/login-mahasiswa' }}"
                        data-inspect-sender="{{ $skenario->pengirim_tiruan ?? 'Tautan Eksternal' }}"
                        data-scan-spot
                        class="ml-2 flex min-h-[44px] flex-1 items-center justify-between gap-2 rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2 text-left font-mono text-xs transition hover:border-[#00F0FF] cursor-pointer">
                    <span class="truncate">
                        <span class="text-[#00E599]" title="Sertifikat TLS/HTTPS">🔒 https://</span><span class="font-bold text-[#F3F4F6]">{{ preg_replace('#^https?://#i', '', $skenario->url_tiruan ?? 'simak-radenfatah.xyz/auth/login-mahasiswa') }}</span>
                    </span>
                    <span class="shrink-0 rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2 py-0.5 text-[10px] font-bold text-[#00F0FF]">
                        BEDAH URL
                    </span>
                </button>
            </div>

            <button type="button"
                    data-scan-trigger
                    class="min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-3.5 py-2 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF] hover:bg-[#00F0FF]/20 transition cursor-pointer">
                ⌖ PINDAI INDIKATOR
            </button>
        </div>

        @if ($skenario->pengirim_tiruan)
            <p data-scan-spot class="mt-2 rounded-sm px-2 py-1 font-mono text-[11px] text-[#9CA3B8] transition">
                Sumber rujukan tautan: <span class="text-[#F3F4F6]">{{ $skenario->pengirim_tiruan }}</span>
            </p>
        @endif
    </div>

    <!-- HUD Scanner Popover (Anatomi URL) -->
    <div data-inspector-panel class="hidden border-b border-[#00F0FF]/40 bg-[#191C2A] px-5 py-4">
        <div class="flex items-center justify-between">
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                // HUD URL ANATOMY SCANNER
            </span>
            <button type="button" data-inspector-close class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6] cursor-pointer">
                [TUTUP ✕]
            </button>
        </div>
        <div class="mt-3 grid gap-3 sm:grid-cols-4 font-mono text-xs">
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">1. Protokol</span>
                <span data-ins-proto class="mt-1 block font-bold text-[#00E599]">HTTPS (Terenkripsi)</span>
            </div>
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">2. Subdomain Umpan</span>
                <span data-ins-sub class="mt-1 block font-bold text-[#FCEE0A]">-</span>
            </div>
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">3. Domain Utama</span>
                <span data-ins-domain class="mt-1 block font-bold text-[#FF003C]">simak-radenfatah.xyz</span>
            </div>
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">4. Path / Ekstensi</span>
                <span data-ins-ext class="mt-1 block font-bold text-[#F3F4F6]">/auth/login-mahasiswa</span>
            </div>
        </div>
    </div>

    <!-- Pratinjau Halaman Login Palsu SIMAK -->
    <div class="bg-[#090A0F] p-6">
        <p class="mb-5 text-sm leading-relaxed text-[#F3F4F6]">{{ $skenario->narasi_kasus }}</p>

        <div class="mx-auto max-w-sm rounded-sm border border-white/10 bg-[#12141E] p-5">
            <div class="text-center">
                <span class="inline-block rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-[#00F0FF]">
                    PRATINJAU SITUS TIRUAN
                </span>
                <h3 class="mt-2 font-mono text-sm font-bold text-[#F3F4F6]">PORTAL AKADEMIK SIMAK</h3>
                <p data-scan-spot class="mt-1 rounded-sm px-2 py-0.5 text-[11px] text-[#FCEE0A] transition">
                    Sesi KRS Anda hampir berakhir, wajib verifikasi sekarang!
                </p>
            </div>

            <div class="mt-4 space-y-3 opacity-85 pointer-events-none select-none" aria-hidden="true">
                <div>
                    <span class="block font-mono text-[10px] text-[#9CA3B8]">NIM MAHASISWA</span>
                    <div class="mt-1 rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs tabular-nums text-[#9CA3B8]">
                        24021450xxx
                    </div>
                </div>
                <div>
                    <span class="block font-mono text-[10px] text-[#9CA3B8]">KATA SANDI SIMAK / SILAYAR</span>
                    <div class="mt-1 rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs text-[#9CA3B8]">
                        ••••••••••••
                    </div>
                </div>
                <div class="rounded-sm bg-[#FCEE0A]/80 py-2 text-center font-mono text-xs font-bold text-[#090A0F]">
                    VERIFIKASI AKUN SIMAK
                </div>
            </div>
        </div>
    </div>
</div>
