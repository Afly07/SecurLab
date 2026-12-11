@extends('layouts.admin', [
    'judulHalaman' => 'LAPORAN REKAPITULASI & EKSPOR ANONIM',
    'subjudulHalaman' => 'Analisis Indeks KAB, Knowing–Doing Gap, skor SUS, serta ekspor CSV & PDF teranonimisasi (R01..Rn)',
])

@section('konten')
<div class="space-y-6">
    <!-- Filter & Tombol Ekspor -->
    <section class="cp-panel rounded-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 p-6 xl:flex-row xl:items-end">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid gap-3 sm:grid-cols-4 grow">
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Filter Angkatan</label>
                    <select name="angkatan" class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs tabular-nums text-[#F3F4F6]">
                        <option value="">Semua Angkatan</option>
                        @foreach ($daftarAngkatan as $th)
                            <option value="{{ $th }}" @selected((string) $filter['angkatan'] === (string) $th)>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Status 5 Tahap</label>
                    <select name="status_selesai" class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 text-xs text-[#F3F4F6]">
                        <option value="">Semua Status</option>
                        <option value="selesai" @selected($filter['status_selesai'] === 'selesai')>Selesai 5 Tahap</option>
                        <option value="belum" @selected($filter['status_selesai'] === 'belum')>Belum Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Cari NIM</label>
                    <input type="text" name="nim" value="{{ $filter['nim'] }}" placeholder="Contoh: 2402145..."
                           class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs tabular-nums text-[#F3F4F6] placeholder-[#9CA3B8]/60">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-4 py-2 font-mono text-xs font-bold text-[#00F0FF] hover:bg-[#00F0FF]/20 cursor-pointer">
                        TERAPKAN
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="inline-flex min-h-[44px] items-center rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2 font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">
                        RESET
                    </a>
                </div>
            </form>

            <!-- Ekspor CSV & PDF Anonim (1 CTA Kuning Utama untuk PDF, Emerald Outline untuk CSV) -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.laporan.ekspor', array_merge(['format' => 'csv'], array_filter($filter))) }}"
                   class="inline-flex min-h-[44px] items-center rounded-sm border border-[#00E599]/50 bg-[#00E599]/10 px-4 py-2.5 font-mono text-xs font-bold text-[#00E599] hover:bg-[#00E599]/20 transition">
                    ⬇ EKSPOR CSV (R01..Rn)
                </a>
                <a href="{{ route('admin.laporan.ekspor', array_merge(['format' => 'pdf'], array_filter($filter))) }}"
                   class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
                    ⬇ EKSPOR PDF (R01..Rn)
                </a>
            </div>
        </div>

        <!-- Tactical Telemetry Strip Ringkasan Kolektif -->
        <div class="grid grid-cols-2 divide-y divide-white/10 sm:grid-cols-4 sm:divide-y-0 sm:divide-x">
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Responden Terfilter</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#F3F4F6]">
                    {{ $ringkasanKolektif['total_responden'] }} <span class="text-xs text-[#00E599]">({{ $ringkasanKolektif['selesai_semua'] }} Tuntas)</span>
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Skor Simulasi</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00F0FF]">
                    {{ $ringkasanKolektif['rata_simulasi'] !== null ? number_format($ringkasanKolektif['rata_simulasi'], 2) : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Knowing–Doing Gap</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#FCEE0A]">
                    {{ $ringkasanKolektif['rata_gap'] !== null ? number_format($ringkasanKolektif['rata_gap'], 2) : '—' }}
                </p>
            </div>
            <div class="p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[#9CA3B8]">Rata Skor SUS</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#00E599]">
                    {{ $ringkasanKolektif['rata_sus'] !== null ? number_format($ringkasanKolektif['rata_sus'], 2) : '—' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Tabel Rekapitulasi Presisi -->
    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
                    <tr>
                        <th class="px-4 py-3.5">KODE</th>
                        <th class="px-4 py-3.5">RESPONDEN (INTERNAL)</th>
                        <th class="px-3 py-3.5 text-right">PRE K/A/B</th>
                        <th class="px-3 py-3.5 text-right">SIMULASI</th>
                        <th class="px-3 py-3.5 text-right">K–D GAP</th>
                        <th class="px-3 py-3.5 text-right">POST K/A/B</th>
                        <th class="px-3 py-3.5 text-right">SKOR SUS</th>
                        <th class="px-4 py-3.5 text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($barisLaporan as $baris)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-4 py-3.5 font-mono font-bold tabular-nums text-[#00F0FF]">{{ $baris['kode_responden'] }}</td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-[#F3F4F6]">{{ $baris['nama'] }}</p>
                                <p class="font-mono text-[11px] tabular-nums text-[#9CA3B8]">{{ $baris['nim'] }} &bull; {{ $baris['angkatan'] }}</p>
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
                            <td colspan="8" class="px-4 py-8 text-center font-mono text-xs text-[#9CA3B8]">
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
