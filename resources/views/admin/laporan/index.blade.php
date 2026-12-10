@extends('layouts.admin', [
    'judulHalaman' => 'LAPORAN REKAPITULASI & EKSPOR ANONIM',
    'subjudulHalaman' => 'Analisis Indeks KAB, Knowing–Doing Gap, skor SUS, serta ekspor CSV & PDF teranonimisasi (R01..Rn)',
])

@section('konten')
<div class="space-y-6">
    <!-- Filter & Tombol Ekspor -->
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6">
        <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-end">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid gap-3 sm:grid-cols-4 grow">
                <div>
                    <label class="block font-mono text-[11px] text-slate-400">FILTER ANGKATAN</label>
                    <select name="angkatan" class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-xs text-slate-100">
                        <option value="">Semua Angkatan</option>
                        @foreach ($daftarAngkatan as $th)
                            <option value="{{ $th }}" @selected((string) $filter['angkatan'] === (string) $th)>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[11px] text-slate-400">STATUS 5 TAHAP</label>
                    <select name="status_selesai" class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-xs text-slate-100">
                        <option value="">Semua Status</option>
                        <option value="selesai" @selected($filter['status_selesai'] === 'selesai')>Selesai 5 Tahap</option>
                        <option value="belum" @selected($filter['status_selesai'] === 'belum')>Belum Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[11px] text-slate-400">CARI NIM</label>
                    <input type="text" name="nim" value="{{ $filter['nim'] }}" placeholder="Contoh: 2402145..."
                           class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 font-mono text-xs text-slate-100 placeholder-slate-500">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-xl border border-cyan-500/40 bg-cyan-500/15 px-4 py-2 font-mono text-xs font-bold text-cyan-300 hover:bg-cyan-500/25 cursor-pointer">
                        TERAPKAN
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 font-mono text-xs text-slate-400 hover:text-slate-200">
                        RESET
                    </a>
                </div>
            </form>

            <!-- Ekspor CSV & PDF Anonim -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.laporan.ekspor', array_merge(['format' => 'csv'], array_filter($filter))) }}"
                   class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-2.5 font-mono text-xs font-bold text-emerald-300 hover:bg-emerald-500/25 transition">
                    ⬇ EKSPOR CSV (R01..Rn)
                </a>
                <a href="{{ route('admin.laporan.ekspor', array_merge(['format' => 'pdf'], array_filter($filter))) }}"
                   class="rounded-xl bg-cyan-500 px-4 py-2.5 font-mono text-xs font-bold text-slate-950 shadow-md shadow-cyan-500/20 hover:bg-cyan-400 transition">
                    ⬇ EKSPOR PDF (R01..Rn)
                </a>
            </div>
        </div>

        <!-- Ringkasan Kolektif Hasil Filter -->
        <div class="mt-6 grid gap-3 sm:grid-cols-4 border-t border-slate-800 pt-5">
            <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-3.5">
                <p class="font-mono text-[10px] text-slate-400">RESPONDEN TERFILTER</p>
                <p class="mt-1 font-mono text-xl font-bold text-slate-100">{{ $ringkasanKolektif['total_responden'] }} ({{ $ringkasanKolektif['selesai_semua'] }} Tuntas)</p>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-3.5">
                <p class="font-mono text-[10px] text-slate-400">RATA SKOR SIMULASI</p>
                <p class="mt-1 font-mono text-xl font-bold text-cyan-400">
                    {{ $ringkasanKolektif['rata_simulasi'] !== null ? number_format($ringkasanKolektif['rata_simulasi'], 2) : '—' }}
                </p>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-3.5">
                <p class="font-mono text-[10px] text-slate-400">RATA KNOWING–DOING GAP</p>
                <p class="mt-1 font-mono text-xl font-bold text-amber-300">
                    {{ $ringkasanKolektif['rata_gap'] !== null ? number_format($ringkasanKolektif['rata_gap'], 2) : '—' }}
                </p>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-3.5">
                <p class="font-mono text-[10px] text-slate-400">RATA SKOR SUS</p>
                <p class="mt-1 font-mono text-xl font-bold text-emerald-400">
                    {{ $ringkasanKolektif['rata_sus'] !== null ? number_format($ringkasanKolektif['rata_sus'], 2) : '—' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Tabel Rekapitulasi -->
    <div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-900/90">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-800 bg-slate-950/80 font-mono text-[11px] text-slate-400">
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
                <tbody class="divide-y divide-slate-800">
                    @forelse ($barisLaporan as $baris)
                        <tr>
                            <td class="px-4 py-3.5 font-mono font-bold text-cyan-400">{{ $baris['kode_responden'] }}</td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-slate-200">{{ $baris['nama'] }}</p>
                                <p class="font-mono text-[11px] text-slate-400">{{ $baris['nim'] }} &bull; {{ $baris['angkatan'] }}</p>
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono text-slate-300">
                                @if ($baris['pre_k'] !== null)
                                    {{ number_format($baris['pre_k'], 0) }}/{{ number_format($baris['pre_a'], 0) }}/{{ number_format($baris['pre_b'], 0) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono font-semibold text-cyan-300">
                                {{ $baris['rata_simulasi'] !== null ? number_format($baris['rata_simulasi'], 1) : '—' }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono text-amber-300">
                                {{ $baris['knowing_doing_gap'] !== null ? number_format($baris['knowing_doing_gap'], 1) : '—' }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono text-emerald-300">
                                @if ($baris['post_k'] !== null)
                                    {{ number_format($baris['post_k'], 0) }}/{{ number_format($baris['post_a'], 0) }}/{{ number_format($baris['post_b'], 0) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono">
                                @if ($baris['skor_sus'] !== null)
                                    <span class="font-bold text-slate-100">{{ number_format($baris['skor_sus'], 1) }}</span>
                                    <span class="block text-[10px] {{ $baris['kategori_sus'] === 'Acceptable' ? 'text-emerald-400' : 'text-amber-300' }}">
                                        {{ $baris['kategori_sus'] }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] {{ $baris['selesai_semua'] ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-400' }}">
                                    {{ $baris['selesai_semua'] ? 'TUNTAS' : 'PROSES' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center font-mono text-xs text-slate-400">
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
