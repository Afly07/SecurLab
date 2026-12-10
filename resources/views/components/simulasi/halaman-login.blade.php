@props(['skenario'])

<div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-950 shadow-xl">
    <!-- Bilah Browser Tiruan -->
    <div class="border-b border-slate-800 bg-slate-900 px-4 py-3">
        <div class="flex items-center gap-2">
            <span class="h-3 w-3 rounded-full bg-rose-500/80"></span>
            <span class="h-3 w-3 rounded-full bg-amber-400/80"></span>
            <span class="h-3 w-3 rounded-full bg-emerald-400/80"></span>
            <div class="ml-2 flex flex-1 items-center gap-2 rounded-lg border border-slate-700 bg-slate-950 px-3 py-1.5 font-mono text-xs">
                <span class="text-emerald-400" title="Sertifikat HTTPS Aktif">🔒 https://</span>
                <span class="truncate text-rose-300 font-semibold">
                    {{ preg_replace('#^https?://#i', '', $skenario->url_tiruan ?? 'siakad-radenfatah.xyz/login') }}
                </span>
            </div>
        </div>
        @if ($skenario->pengirim_tiruan)
            <p class="mt-2 font-mono text-[11px] text-slate-400">Sumber tautan: {{ $skenario->pengirim_tiruan }}</p>
        @endif
    </div>

    <!-- Pratinjau Halaman Login Palsu (Non-Interaktif / Rekayasa) -->
    <div class="p-6 bg-slate-950">
        <p class="mb-5 text-sm leading-relaxed text-slate-300">{{ $skenario->narasi_kasus }}</p>

        <div class="mx-auto max-w-sm rounded-xl border border-slate-800 bg-slate-900/90 p-5">
            <div class="text-center">
                <span class="inline-block rounded border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-0.5 font-mono text-[10px] text-cyan-300">
                    PRATINJAU SITUS TIRUAN
                </span>
                <h3 class="mt-2 font-mono text-sm font-bold text-slate-100">PORTAL AKADEMIK MAHASISWA</h3>
                <p class="text-[11px] text-amber-300">Sesi KRS Anda hampir berakhir, silakan login ulang</p>
            </div>

            <div class="mt-4 space-y-3 opacity-85 pointer-events-none select-none" aria-hidden="true">
                <div>
                    <span class="block font-mono text-[10px] text-slate-400">NIM MAHASISWA</span>
                    <div class="mt-1 rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 font-mono text-xs text-slate-500">
                        24021450xxx
                    </div>
                </div>
                <div>
                    <span class="block font-mono text-[10px] text-slate-400">KATA SANDI SIAKAD</span>
                    <div class="mt-1 rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 font-mono text-xs text-slate-500">
                        ••••••••••••
                    </div>
                </div>
                <div class="rounded-lg bg-cyan-600/60 py-2 text-center font-mono text-xs font-bold text-slate-100">
                    VERIFIKASI AKUN SEKARANG
                </div>
            </div>
        </div>
    </div>
</div>
