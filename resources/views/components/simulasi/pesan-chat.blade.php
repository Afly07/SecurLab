@props(['skenario'])

<div data-sandbox-root class="overflow-hidden rounded-sm border border-white/10 bg-[#12141E]">
    <!-- Header Aplikasi Chat + Tombol Pindai Indikator -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#191C2A] px-4 py-3">
        <button type="button"
                data-url-inspector
                data-inspect-raw="{{ $skenario->url_tiruan ?? 'Daftar_Penerima_Beasiswa_UINRF_2026.apk' }}"
                data-inspect-sender="{{ $skenario->pengirim_tiruan ?? 'Nomor Tidak Dikenal' }}"
                data-scan-spot
                class="flex min-h-[44px] items-center gap-3 rounded-sm border border-transparent px-2 py-1 text-left transition hover:border-[#00F0FF]/50 hover:bg-[#090A0F]/60 cursor-pointer">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm border border-[#00E599]/40 bg-[#00E599]/10 font-mono text-xs font-bold text-[#00E599]">
                MSG
            </span>
            <div>
                <p class="text-sm font-semibold text-[#F3F4F6]">{{ $skenario->pengirim_tiruan ?? 'Nomor Tidak Dikenal' }}</p>
                <p class="font-mono text-[11px] text-[#FCEE0A]">● Klik untuk membedah identitas pengirim &amp; berkas</p>
            </div>
        </button>

        <div class="flex items-center gap-2">
            <button type="button"
                    data-scan-trigger
                    class="min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-3.5 py-2 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF] hover:bg-[#00F0FF]/20 transition cursor-pointer">
                ⌖ PINDAI INDIKATOR
            </button>
        </div>
    </div>

    <!-- HUD Scanner Popover (URL & Sender Inspector) -->
    <div data-inspector-panel class="hidden border-b border-[#00F0FF]/40 bg-[#191C2A] px-5 py-4">
        <div class="flex items-center justify-between">
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                // HUD URL &amp; SENDER INSPECTOR
            </span>
            <button type="button" data-inspector-close class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6] cursor-pointer">
                [TUTUP ✕]
            </button>
        </div>
        <div class="mt-3 grid gap-3 sm:grid-cols-4 font-mono text-xs">
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">1. Kanal / Protokol</span>
                <span data-ins-proto class="mt-1 block font-bold text-[#F3F4F6]">Pesan Instan (WA)</span>
            </div>
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">2. Pengirim / Subdomain</span>
                <span data-ins-sub class="mt-1 block font-bold text-[#FCEE0A]">{{ $skenario->pengirim_tiruan ?? 'Nomor Pribadi' }}</span>
            </div>
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">3. Otoritas / Domain</span>
                <span data-ins-domain class="mt-1 block font-bold text-[#FF003C]">Bukan Kanal Resmi Kampus</span>
            </div>
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                <span class="block text-[10px] uppercase text-[#9CA3B8]">4. Ekstensi / Payload</span>
                <span data-ins-ext class="mt-1 block font-bold text-[#FF003C]">.APK (Installer Android)</span>
            </div>
        </div>
    </div>

    <!-- Area Gelembung Pesan -->
    <div class="space-y-4 bg-[#090A0F] p-5">
        <div data-scan-spot class="mx-auto max-w-lg rounded-sm border border-[#FCEE0A]/40 bg-[#FCEE0A]/10 px-3 py-1.5 text-center font-mono text-[11px] text-[#FCEE0A] transition">
            PERINGATAN KANAL: Nomor pengirim belum terdaftar pada kontak resmi Admin SIMAK / Kemahasiswaan / PUSTIPD.
        </div>

        <div class="max-w-xl rounded-sm border border-white/10 bg-[#12141E] p-4">
            <p class="text-sm leading-relaxed text-[#F3F4F6]">
                {{ $skenario->narasi_kasus }}
            </p>

            @if ($skenario->url_tiruan)
                <div data-scan-spot
                     data-url-inspector
                     data-inspect-raw="{{ $skenario->url_tiruan }}"
                     data-inspect-sender="{{ $skenario->pengirim_tiruan ?? 'Nomor Tidak Dikenal' }}"
                     class="mt-4 flex items-center justify-between gap-3 rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 p-3 cursor-pointer transition hover:bg-[#FF003C]/15">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0 rounded-sm bg-[#FF003C] px-2.5 py-1.5 font-mono text-xs font-bold text-[#F3F4F6]">
                            APK
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-mono text-xs font-semibold text-[#F3F4F6]">{{ $skenario->url_tiruan }}</p>
                            <p class="text-[11px] text-[#9CA3B8]">Klik lampiran ini untuk memindai struktur ekstensi berkas</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-sm border border-[#00F0FF]/50 px-2.5 py-1 font-mono text-[10px] font-bold text-[#00F0FF]">
                        INSPEKSI
                    </span>
                </div>
            @endif

            <p class="mt-2.5 text-right font-mono text-[10px] tabular-nums text-[#9CA3B8]">13:42 WIB &bull; Diteruskan berkali-kali</p>
        </div>
    </div>
</div>
