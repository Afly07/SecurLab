@props(['skenario'])

<div class="overflow-hidden rounded-sm border border-white/10 bg-[#12141E]">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 bg-[#191C2A] px-4 py-3">
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs font-bold text-[#00F0FF]">[NIST-800-63B-ANALYZER]</span>
            <span class="text-xs text-[#F3F4F6]">{{ $skenario->pengirim_tiruan ?? 'Konsol Keamanan Kredensial & MFA/2FA' }}</span>
        </div>
        @if ($skenario->url_tiruan)
            <span class="font-mono text-[11px] text-[#9CA3B8]">{{ $skenario->url_tiruan }}</span>
        @endif
    </div>

    <div class="bg-[#090A0F] p-6 space-y-5">
        <p class="text-sm leading-relaxed text-[#F3F4F6]">{{ $skenario->narasi_kasus }}</p>

        <!-- Real-Time Crack-Time & Pattern Analyzer (100% Client-Side Tanpa Atribut name HTML) -->
        <div class="rounded-sm border border-white/10 bg-[#12141E] p-4 space-y-3">
            <!-- Banner Merah Larangan Kata Sandi Asli (Ethical Sandbox Guardrail) -->
            <div class="rounded-sm border border-[#FF003C]/60 bg-[#FF003C]/15 px-3.5 py-2 font-mono text-xs font-bold uppercase tracking-wider text-[#FF003C]">
                ⚠ JANGAN KETIK KATA SANDI ASLI ANDA — MURNI SIMULASI LOKAL DI PERAMBAN (TANPA DIKIRIM KE SERVER)
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="sandbox-uji-sandi" class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                    REAL-TIME CRACK-TIME &amp; PATTERN ANALYZER (STANDAR NIST SP 800-63B)
                </label>
                <button type="button"
                        data-fill-passphrase="SungaiMusi!74#KampusAman"
                        class="min-h-[36px] rounded-sm border border-[#FCEE0A]/50 bg-[#FCEE0A]/10 px-3 py-1 font-mono text-[11px] font-bold text-[#FCEE0A] hover:bg-[#FCEE0A]/20 transition cursor-pointer">
                    ⚡ CONTOH PASSPHRASE NIST SP 800-63B
                </button>
            </div>

            <!-- Tanpa atribut name agar 100% tidak pernah terkirim ke HTTP request / server log -->
            <input id="sandbox-uji-sandi" type="text" autocomplete="off" spellcheck="false" data-client-only="true"
                   placeholder="Ketik pola contoh (mis. 24021450000, tahun 2004, 123456, atau passphrase)..."
                   class="min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2 font-mono text-xs text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">

            <div class="h-2 w-full overflow-hidden rounded-sm bg-[#191C2A]">
                <div id="sandbox-bar-sandi" class="h-2 w-0 transition-all duration-200 bg-[#9CA3B8]"></div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 font-mono text-xs">
                <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                    <span class="block text-[10px] uppercase text-[#9CA3B8]">Evaluasi NIST SP 800-63B</span>
                    <span id="sandbox-label-sandi" class="mt-1 block font-bold text-[#9CA3B8]">Menunggu input simulasi...</span>
                </div>
                <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3">
                    <span class="block text-[10px] uppercase text-[#9CA3B8]">Estimasi Waktu Bobol (Offline Hash)</span>
                    <span id="sandbox-crack-time" class="mt-1 block font-bold tabular-nums text-[#00F0FF]">—</span>
                </div>
            </div>

            <div id="sandbox-pattern-warning" class="hidden rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-3.5 py-2.5 font-mono text-xs text-[#F3F4F6]"></div>
        </div>
    </div>
</div>
