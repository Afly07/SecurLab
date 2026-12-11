@extends('layouts.admin', [
    'judulHalaman' => 'DASBOR ANALITIK SECURLAB',
    'subjudulHalaman' => 'Telemetri partisipasi mahasiswa, performa skenario simulasi 2D, dan skor System Usability Scale (SUS)',
])

@section('konten')
<div class="space-y-8">
    <!-- Tactical Telemetry Strip 4 KPI Utama (Tanpa Card-in-Card) -->
    <section class="cp-panel rounded-sm border-l-[3px] border-l-[#FCEE0A]">
        <div class="grid grid-cols-2 divide-y divide-white/10 xl:grid-cols-4 xl:divide-y-0 xl:divide-x">
            <div class="p-6">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Total Mahasiswa</p>
                <p class="mt-2 font-mono text-3xl font-bold tabular-nums text-[#F3F4F6]">{{ $totalMahasiswa }}</p>
                <p class="mt-1 text-xs text-[#9CA3B8]">Partisipan terdaftar</p>
            </div>

            <div class="p-6">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Selesai 5 Tahap</p>
                <p class="mt-2 font-mono text-3xl font-bold tabular-nums text-[#00E599]">{{ $selesaiLimaTahap }}</p>
                <p class="mt-1 font-mono text-xs tabular-nums text-[#9CA3B8]">
                    {{ $totalMahasiswa > 0 ? round(($selesaiLimaTahap / $totalMahasiswa) * 100, 1) : 0 }}% ketuntasan penuh
                </p>
            </div>

            <div class="p-6">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Rata Skor Simulasi</p>
                <p class="mt-2 font-mono text-3xl font-bold tabular-nums text-[#00F0FF]">{{ number_format($rataSkorSimulasi, 1) }}</p>
                <p class="mt-1 text-xs text-[#9CA3B8]">Skala 0 – 100 poin</p>
            </div>

            <div class="p-6">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Rata Skor SUS</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="font-mono text-3xl font-bold tabular-nums text-[#FCEE0A]">{{ number_format($rataSus, 1) }}</span>
                    <span class="font-mono text-xs {{ $rataSus > 70 ? 'text-[#00E599]' : 'text-[#9CA3B8]' }}">
                        Target &gt; 70
                    </span>
                </div>
                <p class="mt-1 font-mono text-[11px] tabular-nums text-[#9CA3B8]">
                    Acc: {{ $distribusiSus['Acceptable'] }} &bull; Mar: {{ $distribusiSus['Marginal'] }} &bull; Not: {{ $distribusiSus['Not Acceptable'] }}
                </p>
            </div>
        </div>
    </section>

    <!-- Tabel Presisi Performa Skenario -->
    <section class="cp-panel rounded-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 p-6">
            <div>
                <h2 class="font-hud text-xl font-bold tracking-tight text-[#F3F4F6]">PERFORMA PER SKENARIO SIMULASI 2D</h2>
                <p class="text-xs text-[#9CA3B8]">Distribusi partisipan dan rata-rata skor aktual pada setiap skenario</p>
            </div>
            <a href="{{ route('admin.laporan.index') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2 text-xs">
                BUKA LAPORAN LENGKAP →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
                    <tr>
                        <th class="px-6 py-3.5">KODE</th>
                        <th class="px-4 py-3.5">JUDUL SKENARIO</th>
                        <th class="px-4 py-3.5">PILAR</th>
                        <th class="px-4 py-3.5 text-right">PARTISIPAN</th>
                        <th class="px-6 py-3.5 text-right">RATA SKOR</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($statistikSkenario as $baris)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-6 py-3.5 font-mono text-xs font-bold text-[#00F0FF]">{{ $baris['kode'] }}</td>
                            <td class="px-4 py-3.5 text-[#F3F4F6]">{{ $baris['judul'] }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-[#9CA3B8]">{{ $baris['kategori'] }}</td>
                            <td class="px-4 py-3.5 text-right font-mono tabular-nums text-[#F3F4F6]">{{ $baris['peserta'] }}</td>
                            <td class="px-6 py-3.5 text-right font-mono font-bold tabular-nums {{ $baris['rata_skor'] >= 70 ? 'text-[#00E599]' : 'text-[#FCEE0A]' }}">
                                {{ number_format($baris['rata_skor'], 1) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
