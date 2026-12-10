@props(['skenario'])

<div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-950 shadow-xl">
    <div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-4 py-3">
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs font-bold text-cyan-400">[AUTH-GUARD]</span>
            <span class="text-xs text-slate-300">{{ $skenario->pengirim_tiruan ?? 'Konsol Keamanan Kredensial & 2FA' }}</span>
        </div>
        @if ($skenario->url_tiruan)
            <span class="hidden sm:inline font-mono text-[11px] text-slate-500">{{ $skenario->url_tiruan }}</span>
        @endif
    </div>

    <div class="p-6 space-y-5">
        <p class="text-sm leading-relaxed text-slate-200">{{ $skenario->narasi_kasus }}</p>

        <!-- Alat Uji Kekuatan Sandi Interaktif 2D (Lokal di Browser) -->
        <div class="rounded-xl border border-slate-800 bg-slate-900/90 p-4">
            <div class="flex items-center justify-between">
                <label for="sandbox-uji-sandi" class="font-mono text-xs font-bold text-cyan-400">
                    SIMULATOR ENTROPI SANDI & PROTEKSI OTP (OPSIONAL DICOBA)
                </label>
                <span class="font-mono text-[10px] text-slate-500">LOKAL / TANPA DIKIRIM KE SERVER</span>
            </div>
            <input id="sandbox-uji-sandi" type="text" autocomplete="off"
                   placeholder="Coba ketik pola sandi di sini untuk melihat tingkat ketahanannya..."
                   class="mt-2.5 w-full rounded-lg border border-slate-700 bg-slate-950 px-3.5 py-2 font-mono text-xs text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
            <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-slate-800">
                <div id="sandbox-bar-sandi" class="h-2 w-0 rounded-full bg-slate-700 transition-all duration-200"></div>
            </div>
            <p id="sandbox-label-sandi" class="mt-1.5 font-mono text-[11px] text-slate-400">
                Ketik contoh kata sandi untuk menguji entropi...
            </p>
        </div>
    </div>
</div>
