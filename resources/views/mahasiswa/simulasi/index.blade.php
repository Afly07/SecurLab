@extends('layouts.mahasiswa', ['judulHalaman' => 'Tahap 3 — Arena Simulasi 2D'])

@section('konten')
<div class="space-y-6">
    <!-- Banner Wajib PRD -->
    <div class="rounded-xl border border-amber-400/50 bg-amber-500/10 px-4 py-3 text-center font-mono text-xs sm:text-sm font-bold tracking-wider text-amber-300">
        ⚠ SIMULASI EDUKASI SECURLAB — SEMUA KONTEN ADALAH REKAYASA
    </div>

    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="font-mono text-xs tracking-wider text-cyan-400">// TAHAP 3 — SANDBOX KEPUTUSAN INTERAKTIF</span>
                <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">ARENA SIMULASI 2D</h1>
                <p class="mt-1 text-sm text-slate-400">
                    Setiap skenario hanya dapat dijawab <strong class="text-slate-200">1 kali percobaan</strong>. Selesaikan seluruh {{ $daftarSkenario->count() }} skenario untuk membuka Post-Test KAB.
                </p>
            </div>

            <div class="flex items-center gap-4">
                <div class="rounded-xl border border-slate-800 bg-slate-950 px-4 py-2.5 text-right">
                    <p class="font-mono text-[10px] text-slate-400">PROGRES SKENARIO</p>
                    <p class="font-mono text-lg font-bold text-cyan-400">{{ $jumlahSelesai }} / {{ $daftarSkenario->count() }}</p>
                </div>

                @if ($semuaSelesai)
                    <a href="{{ route('mahasiswa.kab.tampil', 'post_test') }}"
                       class="rounded-xl bg-emerald-500 px-5 py-3 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-emerald-500/20 hover:bg-emerald-400 transition">
                        LANJUT POST-TEST KAB →
                    </a>
                @endif
            </div>
        </div>
    </div>

    @php
        $labelTipe = [
            'pesan_chat' => 'Simulasi Pesan Chat',
            'halaman_login' => 'Simulasi Halaman Login',
            'uji_sandi' => 'Simulasi Sandi & 2FA',
            'privasi_akun' => 'Simulasi Privasi & Izin',
        ];
    @endphp

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($daftarSkenario as $skenario)
            @php
                $riwayatItem = $riwayatPengguna->get($skenario->id);
                $opsiItem = $riwayatItem?->opsiSimulasi;
            @endphp
            <div class="flex flex-col justify-between rounded-2xl border p-6 transition {{ $riwayatItem ? 'border-emerald-500/40 bg-slate-900/90' : 'border-cyan-500/30 bg-slate-900/90 hover:border-cyan-400/60' }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-1 font-mono text-xs font-bold tracking-wider text-cyan-400">
                            {{ $skenario->kode_skenario }}
                        </span>
                        <span class="font-mono text-[11px] text-slate-400">
                            {{ $skenario->kategoriAncaman?->kode_kategori }} &bull; {{ $labelTipe[$skenario->tipe_tampilan] ?? $skenario->tipe_tampilan }}
                        </span>
                    </div>

                    <h2 class="mt-4 font-mono text-base font-bold leading-snug text-slate-100">
                        {{ $skenario->judul_skenario }}
                    </h2>

                    <p class="mt-2 text-xs leading-relaxed text-slate-400 line-clamp-3">
                        {{ $skenario->narasi_kasus }}
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between gap-3">
                    @if ($riwayatItem && $opsiItem)
                        <span class="font-mono text-xs font-bold {{ $opsiItem->adalah_benar ? 'text-emerald-400' : 'text-amber-300' }}">
                            SKOR: {{ $opsiItem->bobot_skor }}/100
                        </span>
                        <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                           class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-2 font-mono text-xs font-bold text-emerald-300 hover:bg-emerald-500/20 transition">
                            LIHAT PEMBAHASAN
                        </a>
                    @else
                        <span class="font-mono text-xs text-slate-500">BELUM DIKERJAKAN</span>
                        <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                           class="rounded-xl bg-cyan-500 px-4 py-2 font-mono text-xs font-bold text-slate-950 shadow-md shadow-cyan-500/20 hover:bg-cyan-400 transition">
                            MASUK SANDBOX →
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
