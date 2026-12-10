@extends('layouts.mahasiswa', ['judulHalaman' => 'Percobaan Terkunci (409)'])

@section('konten')
<div class="mx-auto max-w-xl py-10">
    <div class="rounded-2xl border border-amber-400/50 bg-slate-900/90 p-8 text-center">
        <span class="inline-block rounded-lg border border-amber-400/50 bg-amber-500/10 px-3 py-1 font-mono text-xs font-bold text-amber-300">
            HTTP 409 — PERCOBAAN SUDAH TERKUNCI
        </span>
        <h1 class="mt-4 font-mono text-xl font-bold text-slate-100">
            Skenario {{ $skenario->kode_skenario }} Sudah Dikerjakan
        </h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-400">
            Sesuai aturan pengukuran penelitian SecurLab, setiap skenario simulasi hanya mengizinkan <strong class="text-slate-200">1 kali pengiriman jawaban</strong>. Anda tetap dapat meninjau umpan balik dan indikator ancaman dalam mode baca saja.
        </p>
        <div class="mt-6">
            <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
               class="inline-flex items-center justify-center rounded-xl bg-cyan-500 px-5 py-3 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
                BUKA MODE BACA SAJA →
            </a>
        </div>
    </div>
</div>
@endsection
