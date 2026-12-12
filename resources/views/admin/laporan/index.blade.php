@extends('layouts.admin', [
    'judulHalaman' => 'LAPORAN RISET PSEUDONIM (UU PDP NO. 27/2022)',
    'subjudulHalaman' => 'Rekapitulasi skala seragam 0–100% (Pre, Simulasi, Gap, Post, Retensi, & SUS) dengan kode anonim R01..Rn tanpa eksposur nama/NIM/email',
])

@section('konten')
<div class="space-y-6">
    <!-- Banner Kepatuhan UU PDP & Kontrol Retensi -->
    <div class="cp-panel flex flex-col justify-between gap-4 rounded-sm border-l-[3px] border-l-[#00E599] p-5 sm:flex-row sm:items-center">
        <div>
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00E599]">
                // TATA KELOLA DATA UU PDP NO. 27/2022
            </span>
            <p class="mt-1 text-xs leading-relaxed text-[#9CA3B8]">
                Seluruh tabel rekapitulasi, CSV, dan PDF hanya menampilkan kode pseudonim <strong class="font-mono text-[#F3F4F6]">R01..Rn</strong> beserta demografi agregat dan variabel kontrol tanpa mengekspos nama, NIM, atau alamat email individu.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.laporan.toggle-retensi') }}" data-submit-lock class="shrink-0">
            @csrf
            <button type="submit"
                    class="min-h-[44px] rounded-sm border px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider transition cursor-pointer {{ $undanganRetensiAktif ? 'border-[#FCEE0A] bg-[#FCEE0A]/15 text-[#FCEE0A]' : 'border-[#00F0FF]/50 bg-[#00F0FF]/10 text-[#00F0FF] hover:bg-[#00F0FF]/20' }}">
                {{ $undanganRetensiAktif ? '● UNDANGAN RETENSI: AKTIF (TUTUP)' : '○ BUKA UNDANGAN POST-TEST RETENSI' }}
            </button>
        </form>
    </div>

    <!-- Filter Variabel Demografi/Kontrol & Tombol Ekspor -->
    <section class="cp-panel rounded-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 p-6 xl:flex-row xl:items-end">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid gap-3 sm:grid-cols-5 grow">
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Angkatan</label>
                    <select name="angkatan" class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs tabular-nums text-[#F3F4F6]">
                        <option value="">Semua</option>
                        @foreach ($daftarAngkatan as $th)
                            <option value="{{ $th }}" @selected((string) $filter['angkatan'] === (string) $th)>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Status 5 Tahap</label>
                    <select name="status_selesai" class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 text-xs text-[#F3F4F6]">
                        <option value="">Semua Status</option>
                        <option value="selesai" @selected($filter['status_selesai'] === 'selesai')>Tuntas 5 Tahap</option>
                        <option value="belum" @selected($filter['status_selesai'] === 'belum')>Belum Tuntas</option>
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Pra-Survei</label>
                    <select name="pernah_prasurvei" class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 text-xs text-[#F3F4F6]">
                        <option value="">Semua</option>
                        <option value="1" @selected($filter['pernah_prasurvei'] === '1')>Pernah (Ya)</option>
                        <option value="0" @selected($filter['pernah_prasurvei'] === '0')>Belum (Tidak)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">MK Keamanan</label>
                    <select name="sudah_mk_keamanan" class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 text-xs text-[#F3F4F6]">
                        <option value="">Semua</option>
                        <option value="1" @selected($filter['sudah_mk_keamanan'] === '1')>Sudah (Ya)</option>
                        <option value="0" @selected($filter['sudah_mk_keamanan'] === '0')>Belum (Tidak)</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-4 py-2 font-mono text-xs font-bold text-[#00F0FF] hover:bg-[#00F0FF]/20 cursor-pointer">
                        FILTER
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">
                        RESET
                    </a>
                </div>
            </form>

            <!-- Ekspor CSV & PDF Anonim -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.laporan.ekspor', array_merge(['format' => 'csv'], array_filter($filter, fn ($v) => $v !== ''))) }}"
                   class="inline-flex min-h-[44px] items-center rounded-sm border border-[#00E599]/50 bg-[#00E599]/10 px-4 py-2.5 font-mono text-xs font-bold text-[#00E599] hover:bg-[#00E599]/20 transition">
                    ⬇ EKSPOR CSV (R01..Rn)
                </a>
                <a href="{{ route('admin.laporan.ekspor', array_merge(['format' => 'pdf'], array_filter($filter, fn ($v) => $v !== ''))) }}"
                   class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
                    ⬇ EKSPOR PDF (R01..Rn)
                </a>
            </div>
        </div>

        <!-- Tactical Telemetry Strip Ringkasan Kolektif -->
        <div class="grid grid-cols-2 divide-y divide-white/10 sm:grid-cols-5 sm:divide-y-0 sm:divide-x">
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Responden</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#F3F4F6]">
                    {{ $ringkasanKolektif['total_responden'] }} <span class="text-xs text-[#00E599]">({{ $ringkasanKolektif['selesai_semua'] }} Tuntas)</span>
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Simulasi</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00F0FF]">
                    {{ $ringkasanKolektif['rata_simulasi'] !== null ? number_format($ringkasanKolektif['rata_simulasi'], 1) : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Gap (B_Pre − Sim)</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#FCEE0A]">
                    {{ $ringkasanKolektif['rata_gap'] !== null ? number_format($ringkasanKolektif['rata_gap'], 1) : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Retensi</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00F0FF]">
                    {{ $ringkasanKolektif['rata_retensi'] !== null ? number_format($ringkasanKolektif['rata_retensi'], 1) . '%' : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Skor SUS</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00E599]">
                    {{ $ringkasanKolektif['rata_sus'] !== null ? number_format($ringkasanKolektif['rata_sus'], 1) : '—' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Tabel Rekapitulasi Presisi (Pseudonim Murni R01..Rn) -->
    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
                    <tr>
                        <th class="px-4 py-3.5">KODE</th>
                        <th class="px-3 py-3.5">DEMOGRAFI &amp; KONTROL</th>
                        <th class="px-3 py-3.5 text-right">PRE K/A/B</th>
                        <th class="px-3 py-3.5 text-right">SIMULASI</th>
                        <th class="px-3 py-3.5 text-right">GAP</th>
                        <th class="px-3 py-3.5 text-right">POST K/A/B</th>
                        <th class="px-3 py-3.5 text-right">RETENSI K/A/B</th>
                        <th class="px-3 py-3.5 text-right">SKOR SUS</th>
                        <th class="px-4 py-3.5 text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($barisLaporan as $baris)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-4 py-3.5 font-mono font-bold tabular-nums text-[#00F0FF]">{{ $baris['kode_responden'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-[11px] tabular-nums">
                                <span class="text-[#F3F4F6]">Angkt {{ $baris['angkatan'] ?? '-' }} &bull; {{ $baris['jenis_kelamin'] ?? '-' }}</span>
                                <span class="block text-[10px] text-[#9CA3B8]">
                                    PS: {{ $baris['pernah_prasurvei'] ? 'Ya' : 'Tdk' }} | MK: {{ $baris['sudah_mk_keamanan'] ? 'Ya' : 'Tdk' }}
                                </span>
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono tabular-nums text-[#F3F4F6]">
                                @if ($baris['pre_k'] !== null)
                                    {{ number_format($baris['pre_k'], 0) }}/{{ number_format($baris['pre_a'], 0) }}/{{ number_format($baris['pre_b'], 0) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono font-semibold tabular-nums text-[#00F0FF]">
                                {{ $baris['rata_simulasi'] !== null ? number_format($baris['rata_simulasi'], 1) : '—' }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono tabular-nums text-[#FCEE0A]">
                                {{ $baris['knowing_doing_gap'] !== null ? number_format($baris['knowing_doing_gap'], 1) : '—' }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono tabular-nums text-[#00E599]">
                                @if ($baris['post_k'] !== null)
                                    {{ number_format($baris['post_k'], 0) }}/{{ number_format($baris['post_a'], 0) }}/{{ number_format($baris['post_b'], 0) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono tabular-nums text-[#00F0FF]">
                                @if ($baris['retensi_k'] !== null)
                                    {{ number_format($baris['retensi_k'], 0) }}/{{ number_format($baris['retensi_a'], 0) }}/{{ number_format($baris['retensi_b'], 0) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono tabular-nums">
                                @if ($baris['skor_sus'] !== null)
                                    <span class="font-bold text-[#F3F4F6]">{{ number_format($baris['skor_sus'], 1) }}</span>
                                    <span class="block text-[10px] {{ $baris['kategori_sus'] === 'Acceptable' ? 'text-[#00E599]' : 'text-[#FCEE0A]' }}">
                                        {{ $baris['kategori_sus'] }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="rounded-sm border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $baris['selesai_semua'] ? 'border-[#00E599]/40 bg-[#00E599]/10 text-[#00E599]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }}">
                                    {{ $baris['selesai_semua'] ? 'TUNTAS' : 'PROSES' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center font-mono text-xs text-[#9CA3B8]">
                                Belum ada data responden yang memenuhi filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
