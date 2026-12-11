@extends('layouts.mahasiswa', ['judulHalaman' => 'Tahap 3 — Arena Simulasi 2D'])

@section('konten')
<div class="space-y-6">
    <!-- Banner Wajib PRD (.cp-hazard-bar) -->
    <div class="cp-hazard-bar rounded-sm px-4 py-3 text-center font-mono text-xs sm:text-sm font-bold uppercase tracking-wider text-[#FCEE0A]">
        ⚠ SIMULASI EDUKASI SECURLAB — SEMUA KONTEN ADALAH REKAYASA
    </div>

    <section class="cp-panel rounded-sm border-l-[3px] border-l-[#FCEE0A] p-6">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// TAHAP 03 — SANDBOX KEPUTUSAN TAKTIS</span>
                <h1 class="mt-1 font-hud text-3xl font-bold tracking-tight text-[#F3F4F6]">ARENA SIMULASI 2D INTERAKTIF</h1>
                <p class="mt-1 text-sm text-[#9CA3B8]">
                    Setiap skenario dikunci <strong class="text-[#F3F4F6]">1 kali percobaan</strong>. Gunakan alat inspeksi interaktif sebelum mengunci keputusan Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <div class="rounded-sm border border-white/10 bg-[#090A0F] px-4 py-2.5 text-right">
                    <p class="font-mono text-[10px] uppercase text-[#9CA3B8]">PROGRES SKENARIO</p>
                    <p class="font-mono text-lg font-bold tabular-nums text-[#00F0FF]">{{ $jumlahSelesai }} / {{ $daftarSkenario->count() }}</p>
                </div>

                @if ($semuaSelesai)
                    <a href="{{ route('mahasiswa.kab.tampil', 'post_test') }}"
                       class="cp-btn-primary inline-flex min-h-[44px] items-center px-6 py-2.5 text-sm">
                        LANJUT POST-TEST KAB →
                    </a>
                @endif
            </div>
        </div>
    </section>

    @php
        $labelTipe = [
            'pesan_chat' => 'Inspektor Pesan',
            'halaman_login' => 'Inspektor URL Login',
            'uji_sandi' => 'Analyzer Sandi & MFA',
            'privasi_akun' => 'Simulator Privasi',
        ];
        $petaPertamaBelum = $daftarSkenario->first(fn ($s) => ! $riwayatPengguna->has($s->id));
    @endphp

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($daftarSkenario as $skenario)
            @php
                $riwayatItem = $riwayatPengguna->get($skenario->id);
                $opsiItem = $riwayatItem?->opsiSimulasi;
                $adalahTargetUtama = ! $semuaSelesai && $petaPertamaBelum && $petaPertamaBelum->id === $skenario->id;
            @endphp
            <div class="cp-panel cp-panel-interactive flex flex-col justify-between rounded-sm p-6 {{ $riwayatItem ? 'border-l-[3px] border-l-[#00E599]' : ($adalahTargetUtama ? 'border-l-[3px] border-l-[#FCEE0A]' : '') }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-xs font-bold text-[#00F0FF]">
                            {{ $skenario->kode_skenario }}
                        </span>
                        <span class="font-mono text-[11px] text-[#9CA3B8]">
                            {{ $skenario->kategoriAncaman?->kode_kategori }} &bull; {{ $labelTipe[$skenario->tipe_tampilan] ?? $skenario->tipe_tampilan }}
                        </span>
                    </div>

                    <h2 class="mt-4 font-hud text-xl font-bold leading-snug text-[#F3F4F6]">
                        {{ $skenario->judul_skenario }}
                    </h2>

                    <p class="mt-2 text-xs leading-relaxed text-[#9CA3B8] line-clamp-3">
                        {{ $skenario->narasi_kasus }}
                    </p>
                </div>

                <div class="mt-6 flex items-center justify-between gap-3 border-t border-white/10 pt-4">
                    @if ($riwayatItem && $opsiItem)
                        <span class="font-mono text-xs font-bold tabular-nums {{ $opsiItem->adalah_benar ? 'text-[#00E599]' : 'text-[#FF003C]' }}">
                            SKOR: {{ $opsiItem->bobot_skor }}/100
                        </span>
                        <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                           class="inline-flex min-h-[44px] items-center rounded-sm border border-[#00E599]/40 bg-[#00E599]/10 px-4 py-2 font-mono text-xs font-bold text-[#00E599] hover:bg-[#00E599]/20 transition">
                            PEMBAHASAN
                        </a>
                    @elseif ($adalahTargetUtama)
                        <span class="font-mono text-[11px] font-bold text-[#FCEE0A]">TARGET AKTIF</span>
                        <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                           class="cp-btn-primary inline-flex min-h-[44px] items-center px-4 py-2 text-xs">
                            MASUK SANDBOX →
                        </a>
                    @else
                        <span class="font-mono text-[11px] text-[#9CA3B8]">BELUM DIKERJAKAN</span>
                        <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                           class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2 font-mono text-xs font-bold text-[#00F0FF] hover:border-[#00F0FF] transition">
                            BUKA →
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
