@props(['skenario'])

<div class="overflow-hidden rounded-2xl border border-emerald-500/30 bg-slate-950 shadow-xl">
    <!-- Header Aplikasi Chat -->
    <div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-4 py-3">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full border border-emerald-500/40 bg-emerald-500/15 font-mono text-xs font-bold text-emerald-300">
                WA
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-100">{{ $skenario->pengirim_tiruan ?? 'Nomor Tidak Dikenal' }}</p>
                <p class="font-mono text-[11px] text-amber-300">● Nomor belum tersimpan di kontak Anda</p>
            </div>
        </div>
        <span class="rounded border border-slate-700 bg-slate-950 px-2 py-0.5 font-mono text-[10px] text-slate-400">CHAT SANDBOX</span>
    </div>

    <!-- Area Gelembung Pesan -->
    <div class="space-y-4 p-5 bg-slate-950/95">
        <div class="mx-auto max-w-md rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-center text-[11px] text-amber-200">
            Pengirim ini bukan kontak resmi terverifikasi institusi.
        </div>

        <div class="max-w-lg rounded-2xl rounded-tl-none border border-slate-800 bg-slate-900 p-4 shadow">
            <p class="text-sm leading-relaxed text-slate-200">
                {{ $skenario->narasi_kasus }}
            </p>

            @if ($skenario->url_tiruan)
                <div class="mt-3 flex items-center justify-between gap-3 rounded-xl border border-rose-500/40 bg-rose-500/10 p-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0 rounded-lg bg-rose-500/20 px-2.5 py-1.5 font-mono text-xs font-bold text-rose-300">
                            APK
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-mono text-xs font-semibold text-rose-200">{{ $skenario->url_tiruan }}</p>
                            <p class="text-[11px] text-rose-300/80">Paket Instalasi Aplikasi Android</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded border border-rose-400/40 px-2 py-1 font-mono text-[10px] text-rose-300">UNDUH</span>
                </div>
            @endif

            <p class="mt-2 text-right font-mono text-[10px] text-slate-500">13:42 WIB</p>
        </div>
    </div>
</div>
