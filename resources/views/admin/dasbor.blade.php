@extends('layouts.admin', [
    'judulHalaman' => 'DASBOR ANALITIK SECURLAB',
    'subjudulHalaman' => 'Pemantauan partisipasi mahasiswa, performa skenario simulasi 2D, dan skor System Usability Scale (SUS)',
])

@section('konten')
<div class="space-y-8">
    <!-- 4 Kartu KPI Utama (PRD 5.3) -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-5">
            <p class="font-mono text-xs text-slate-400">TOTAL MAHASISWA</p>
            <p class="mt-2 font-mono text-3xl font-bold text-slate-100">{{ $totalMahasiswa }}</p>
            <p class="mt-1 text-xs text-slate-400">Akun mahasiswa terdaftar</p>
        </div>

        <div class="rounded-2xl border border-emerald-500/35 bg-slate-900/90 p-5">
            <p class="font-mono text-xs text-slate-400">SELESAI 5 TAHAP</p>
            <p class="mt-2 font-mono text-3xl font-bold text-emerald-400">{{ $selesaiLimaTahap }}</p>
            <p class="mt-1 text-xs text-slate-400">
                {{ $totalMahasiswa > 0 ? round(($selesaiLimaTahap / $totalMahasiswa) * 100, 1) : 0 }}% tingkat ketuntasan penuh
            </p>
        </div>

        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-5">
            <p class="font-mono text-xs text-slate-400">RATA-RATA SKOR SIMULASI</p>
            <p class="mt-2 font-mono text-3xl font-bold text-cyan-400">{{ number_format($rataSkorSimulasi, 1) }}</p>
            <p class="mt-1 text-xs text-slate-400">Skala 0 – 100 poin</p>
        </div>

        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-5">
            <p class="font-mono text-xs text-slate-400">RATA-RATA SKOR SUS</p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="font-mono text-3xl font-bold text-cyan-300">{{ number_format($rataSus, 1) }}</span>
                <span class="font-mono text-xs {{ $rataSus > 70 ? 'text-emerald-400' : 'text-amber-300' }}">
                    Target &gt; 70
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-400">
                Acceptable: {{ $distribusiSus['Acceptable'] }} &bull; Marginal: {{ $distribusiSus['Marginal'] }} &bull; Not: {{ $distribusiSus['Not Acceptable'] }}
            </p>
        </div>
    </div>

    <!-- Statistik Skenario Simulasi -->
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-mono text-base font-bold tracking-wider text-cyan-400">PERFORMA PER SKENARIO SIMULASI 2D</h2>
                <p class="text-xs text-slate-400">Distribusi partisipan dan rata-rata skor untuk setiap skenario</p>
            </div>
            <a href="{{ route('admin.laporan.index') }}" class="rounded-xl bg-cyan-500 px-4 py-2 font-mono text-xs font-bold text-slate-950 hover:bg-cyan-400 transition">
                BUKA LAPORAN LENGKAP →
            </a>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 font-mono text-xs text-slate-400">
                    <tr>
                        <th class="py-3 pr-4">KODE</th>
                        <th class="py-3 px-4">JUDUL SKENARIO</th>
                        <th class="py-3 px-4">PILAR</th>
                        <th class="py-3 px-4 text-right">PARTISIPAN</th>
                        <th class="py-3 pl-4 text-right">RATA SKOR</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @foreach ($statistikSkenario as $baris)
                        <tr>
                            <td class="py-3 pr-4 font-mono text-xs font-bold text-cyan-400">{{ $baris['kode'] }}</td>
                            <td class="py-3 px-4 text-slate-200">{{ $baris['judul'] }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-400">{{ $baris['kategori'] }}</td>
                            <td class="py-3 px-4 text-right font-mono text-slate-200">{{ $baris['peserta'] }}</td>
                            <td class="py-3 pl-4 text-right font-mono font-bold {{ $baris['rata_skor'] >= 70 ? 'text-emerald-400' : 'text-amber-300' }}">
                                {{ number_format($baris['rata_skor'], 1) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
