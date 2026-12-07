@extends('layouts.mahasiswa', ['judulHalaman' => $labelTahap])

@section('konten')
@php
    $labelDimensi = [
        'knowledge' => 'Dimensi Pengetahuan (Knowledge)',
        'attitude' => 'Dimensi Sikap (Attitude)',
        'behavior' => 'Dimensi Perilaku (Behavior)',
    ];
    $labelLikert = [
        1 => 'Sangat Tidak Setuju',
        2 => 'Tidak Setuju',
        3 => 'Ragu-ragu / Netral',
        4 => 'Setuju',
        5 => 'Sangat Setuju',
    ];
@endphp

<div class="mx-auto max-w-4xl">
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="font-mono text-xs tracking-wider text-cyan-400">
                    // INSTRUMEN KESADARAN KEAMANAN INFORMASI (KAB)
                </span>
                <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">
                    {{ strtoupper($labelTahap) }}
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Pilih angka skala <strong class="text-slate-200">1 (Sangat Tidak Setuju)</strong> hingga <strong class="text-slate-200">5 (Sangat Setuju)</strong> sesuai kondisi Anda yang sebenarnya. Tidak ada pengurangan nilai kejujuran pada kuesioner ini.
                </p>
            </div>

            @if ($sudahSelesai)
                <span class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-3.5 py-1.5 font-mono text-xs font-bold text-emerald-300">
                    SUDAH TERSIMPAN ✓
                </span>
            @endif
        </div>

        @if ($sudahSelesai && $indeksTahap)
            <div class="mt-6 grid gap-3 rounded-xl border border-emerald-500/30 bg-slate-950/90 p-4 sm:grid-cols-4">
                <div>
                    <p class="font-mono text-[11px] text-slate-400">KNOWLEDGE</p>
                    <p class="font-mono text-xl font-bold text-cyan-400">{{ number_format($indeksTahap['knowledge'], 1) }}</p>
                </div>
                <div>
                    <p class="font-mono text-[11px] text-slate-400">ATTITUDE</p>
                    <p class="font-mono text-xl font-bold text-cyan-400">{{ number_format($indeksTahap['attitude'], 1) }}</p>
                </div>
                <div>
                    <p class="font-mono text-[11px] text-slate-400">BEHAVIOR</p>
                    <p class="font-mono text-xl font-bold text-cyan-400">{{ number_format($indeksTahap['behavior'], 1) }}</p>
                </div>
                <div>
                    <p class="font-mono text-[11px] text-slate-400">RATA-RATA INDEKS</p>
                    <p class="font-mono text-xl font-bold text-emerald-400">{{ number_format($indeksTahap['rata_rata'], 1) }}</p>
                </div>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('mahasiswa.kab.simpan', $tahap) }}" class="mt-6 space-y-8">
        @csrf

        @foreach (['knowledge', 'attitude', 'behavior'] as $dimensi)
            @php
                $butirDimensi = $daftarPertanyaan->where('dimensi', $dimensi);
            @endphp

            @if ($butirDimensi->isNotEmpty())
                <section class="space-y-4">
                    <div class="border-l-4 border-cyan-400 pl-3">
                        <h2 class="font-mono text-base font-bold tracking-wider text-slate-100">
                            {{ strtoupper($labelDimensi[$dimensi]) }}
                        </h2>
                    </div>

                    @foreach ($butirDimensi as $butir)
                        @php
                            $nilaiTerpilih = (int) old("jawaban.{$butir->id}", $petaJawaban[$butir->id] ?? 0);
                        @endphp

                        <div class="rounded-2xl border border-cyan-500/25 bg-slate-900/90 p-5 sm:p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-0.5 font-mono text-xs font-bold tracking-wider text-cyan-400">
                                    {{ $butir->kode_butir }}
                                </span>
                                <span class="font-mono text-[11px] text-slate-400">
                                    {{ $butir->kategoriAncaman?->kode_kategori ?? 'UMUM' }}
                                </span>
                            </div>

                            <p class="mt-3 text-sm sm:text-base leading-relaxed text-slate-100">
                                {{ $butir->teks_pertanyaan }}
                            </p>

                            <div class="mt-4 grid grid-cols-5 gap-2 sm:gap-3">
                                @foreach ($labelLikert as $angka => $keterangan)
                                    <label class="relative flex flex-col items-center justify-center rounded-xl border p-2.5 text-center transition {{ $sudahSelesai ? 'cursor-default' : 'cursor-pointer hover:border-cyan-400/60' }} {{ $nilaiTerpilih === $angka ? 'border-cyan-400 bg-cyan-500/15 text-cyan-300 shadow-md shadow-cyan-500/15' : 'border-slate-800 bg-slate-950/80 text-slate-400' }}">
                                        <input type="radio"
                                               name="jawaban[{{ $butir->id }}]"
                                               value="{{ $angka }}"
                                               @checked($nilaiTerpilih === $angka)
                                               @disabled($sudahSelesai)
                                               required
                                               class="sr-only peer">
                                        <span class="font-mono text-base font-bold peer-checked:text-cyan-300">{{ $angka }}</span>
                                        <span class="mt-1 hidden text-[10px] leading-tight sm:block peer-checked:text-cyan-200">{{ $keterangan }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="mt-1.5 flex justify-between text-[10px] text-slate-500 sm:hidden">
                                <span>1: Sangat Tidak Setuju</span>
                                <span>5: Sangat Setuju</span>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        @endforeach

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <a href="{{ route('mahasiswa.dasbor') }}" class="rounded-xl border border-slate-700 bg-slate-900 px-5 py-3 font-mono text-xs text-slate-300 hover:border-slate-500">
                ← KEMBALI KE DASBOR
            </a>

            @if (! $sudahSelesai)
                <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition cursor-pointer">
                    SIMPAN JAWABAN {{ $tahap === 'pre_test' ? 'PRE-TEST' : 'POST-TEST' }} →
                </button>
            @else
                @if ($tahap === 'pre_test')
                    <a href="{{ route('mahasiswa.modul.index') }}" class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
                        LANJUT KE MODUL EDUKASI →
                    </a>
                @else
                    <a href="{{ route('mahasiswa.evaluasi-sus.index') }}" class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
                        LANJUT KE EVALUASI SUS →
                    </a>
                @endif
            @endif
        </div>
    </form>
</div>
@endsection
