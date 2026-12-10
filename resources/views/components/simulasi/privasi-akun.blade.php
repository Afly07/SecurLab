@props(['skenario'])

<div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-950 shadow-xl">
    <div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-4 py-3">
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs font-bold text-rose-400">[PRIVACY-INSPECTOR]</span>
            <span class="text-xs text-slate-300">{{ $skenario->pengirim_tiruan ?? 'Panel Privasi & Izin Akses' }}</span>
        </div>
        <span class="rounded border border-amber-400/40 bg-amber-500/10 px-2 py-0.5 font-mono text-[10px] text-amber-300">
            AUDIT PRIVASI
        </span>
    </div>

    <div class="p-6 space-y-5">
        <p class="text-sm leading-relaxed text-slate-200">{{ $skenario->narasi_kasus }}</p>

        <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-rose-500/35 bg-rose-500/10 p-4">
                <p class="font-mono text-xs font-bold text-rose-300">DATA / AKSES TEREKSPOS</p>
                <ul class="mt-2 space-y-1 text-xs text-slate-300 font-mono">
                    @if (str_contains(strtolower($skenario->judul_skenario), 'izin'))
                        <li>• Galeri Foto (Relevan)</li>
                        <li class="text-rose-300">• Baca & Kirim SMS (Risiko OTP!)</li>
                        <li class="text-rose-300">• Daftar Kontak Telepon (Berlebihan)</li>
                        <li class="text-rose-300">• Lokasi Presisi Latar Belakang</li>
                    @else
                        <li class="text-rose-300">• Visibilitas Akun: PUBLIK (Semua Orang)</li>
                        <li class="text-rose-300">• Dokumen: Foto KTM + NIM + Barcode</li>
                        <li class="text-rose-300">• Geotag: Titik Lokasi Kos Real-Time</li>
                    @endif
                </ul>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900/90 p-4">
                <p class="font-mono text-xs font-bold text-cyan-400">KONTEKS TARGET</p>
                <p class="mt-2 font-mono text-xs text-slate-300 break-all">{{ $skenario->url_tiruan ?? ' perangkat-seluler://privasi ' }}</p>
                <p class="mt-2 text-xs leading-relaxed text-slate-400">
                    Evaluasi apakah informasi pribadi atau hak akses sistem yang diminta benar-benar proporsional dengan kebutuhan layanan.
                </p>
            </div>
        </div>
    </div>
</div>
