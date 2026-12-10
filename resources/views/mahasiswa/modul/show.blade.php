@extends('layouts.mahasiswa', ['judulHalaman' => $modul->judul_modul])

@section('konten')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('mahasiswa.modul.index') }}" class="font-mono text-xs text-cyan-400 hover:text-cyan-300">
            ← KEMBALI KE DAFTAR MODUL
        </a>
    </div>

    <article class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-10">
        <div class="flex flex-wrap items-center gap-3">
            <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-3 py-1 font-mono text-xs font-bold tracking-wider text-cyan-400">
                {{ $modul->kategoriAncaman?->kode_kategori }} — {{ $modul->kategoriAncaman?->nama_kategori }}
            </span>
            <span class="font-mono text-xs text-emerald-400">ESTIMASI {{ $modul->estimasi_menit }} MENIT</span>
        </div>

        <h1 class="mt-4 font-mono text-2xl sm:text-3xl font-bold tracking-wide text-slate-100">
            {{ $modul->judul_modul }}
        </h1>

        <p class="mt-3 rounded-xl border border-slate-800 bg-slate-950/80 p-4 text-sm leading-relaxed text-slate-300">
            {{ $modul->ringkasan }}
        </p>

        <div class="mt-8 space-y-4 text-base leading-relaxed text-slate-200 [&_h3]:mt-6 [&_h3]:font-mono [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-cyan-400 [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2 [&_strong]:text-slate-100 [&_code]:rounded [&_code]:bg-slate-950 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-cyan-300">
            {!! $kontenHtml !!}
        </div>
    </article>

    @if ($skenarioTerkait->isNotEmpty())
        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6">
            <h2 class="font-mono text-sm font-bold tracking-wider text-cyan-400">
                UJI PEMAHAMAN DI ARENA SIMULASI ({{ $modul->kategoriAncaman?->kode_kategori }})
            </h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($skenarioTerkait as $skenario)
                    <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                       class="flex items-center justify-between rounded-xl border border-slate-800 bg-slate-950/80 p-4 hover:border-cyan-400/60 transition">
                        <div>
                            <span class="font-mono text-xs font-bold text-cyan-400">{{ $skenario->kode_skenario }}</span>
                            <p class="mt-0.5 text-sm font-medium text-slate-200">{{ $skenario->judul_skenario }}</p>
                        </div>
                        <span class="font-mono text-xs text-cyan-400">MULAI →</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
