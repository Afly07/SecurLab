@props(['skenario'])

<div data-privacy-sim class="overflow-hidden rounded-sm border border-white/10 bg-[#12141E]">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 bg-[#191C2A] px-4 py-3">
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs font-bold text-[#FF003C]">[PRIVACY-EXPOSURE-SIM]</span>
            <span class="text-xs text-[#F3F4F6]">{{ $skenario->pengirim_tiruan ?? 'Simulator Eksposur Privasi & Izin Aplikasi' }}</span>
        </div>
        <span class="rounded-sm border border-[#FCEE0A]/50 bg-[#FCEE0A]/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#FCEE0A]">
            INTERACTIVE AUDIT
        </span>
    </div>

    <div class="bg-[#090A0F] p-6 space-y-5">
        <p class="text-sm leading-relaxed text-[#F3F4F6]">{{ $skenario->narasi_kasus }}</p>

        <!-- Interactive Privacy Exposure Simulator -->
        <div class="grid gap-4 lg:grid-cols-5">
            <div class="lg:col-span-3 rounded-sm border border-white/10 bg-[#12141E] p-4 space-y-3">
                <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                    UJI SAKELAR IZIN &amp; VISIBILITAS (SIMULASI DAMPAK)
                </p>

                @php
                    $modeIzin = str_contains(strtolower($skenario->judul_skenario), 'izin');
                @endphp

                <label class="flex min-h-[44px] items-center justify-between gap-3 rounded-sm border border-white/10 bg-[#090A0F] px-3.5 py-2.5 cursor-pointer">
                    <span class="text-xs text-[#F3F4F6]">
                        {{ $modeIzin ? 'Akses Baca & Kirim SMS (Potensi Sadap OTP)' : 'Visibilitas Akun Publik + Foto KTM/NIM Terbuka' }}
                    </span>
                    <input type="checkbox" data-privacy-toggle data-risk-weight="45" checked
                           class="h-4 w-4 rounded-sm border-white/25 bg-[#12141E] text-[#FF003C]">
                </label>

                <label class="flex min-h-[44px] items-center justify-between gap-3 rounded-sm border border-white/10 bg-[#090A0F] px-3.5 py-2.5 cursor-pointer">
                    <span class="text-xs text-[#F3F4F6]">
                        {{ $modeIzin ? 'Pelacakan Lokasi Presisi di Latar Belakang' : 'Tag Lokasi Kos / Keberadaan Real-Time' }}
                    </span>
                    <input type="checkbox" data-privacy-toggle data-risk-weight="30" checked
                           class="h-4 w-4 rounded-sm border-white/25 bg-[#12141E] text-[#FF003C]">
                </label>

                <label class="flex min-h-[44px] items-center justify-between gap-3 rounded-sm border border-white/10 bg-[#090A0F] px-3.5 py-2.5 cursor-pointer">
                    <span class="text-xs text-[#F3F4F6]">
                        {{ $modeIzin ? 'Akses Seluruh Daftar Kontak Telepon' : 'Sinkronisasi Kontak & Metadata Profil Lengkap' }}
                    </span>
                    <input type="checkbox" data-privacy-toggle data-risk-weight="20" checked
                           class="h-4 w-4 rounded-sm border-white/25 bg-[#12141E] text-[#FF003C]">
                </label>
            </div>

            <div class="lg:col-span-2 rounded-sm border border-white/10 bg-[#12141E] p-4 flex flex-col justify-between">
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">INDEKS EKSPOSUR DATA PRIBADI</span>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span data-exposure-score class="font-mono text-3xl font-bold tabular-nums text-[#FF003C]">95%</span>
                        <span data-exposure-badge class="rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#FF003C]">
                            EKSPLOITASI TINGGI
                        </span>
                    </div>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-sm bg-[#191C2A]">
                        <div data-exposure-bar class="h-2 bg-[#FF003C] transition-all duration-200" style="width: 95%"></div>
                    </div>
                </div>

                <p data-exposure-desc class="mt-4 font-mono text-[11px] leading-relaxed text-[#9CA3B8]">
                    Matikan sakelar izin/eksposur yang tidak relevan di samping untuk mensimulasikan prinsip Least Privilege sebelum memilih opsi keputusan.
                </p>
            </div>
        </div>
    </div>
</div>
