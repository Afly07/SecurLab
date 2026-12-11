@extends('layouts.mahasiswa', ['judulHalaman' => 'Percobaan Terkunci (409)'])

@section('konten')
<div class="mx-auto max-w-xl py-10">
    <div class="cp-panel cp-cut-md rounded-sm border-l-[3px] border-l-[#FCEE0A] p-8 text-center">
        <span class="inline-block rounded-sm border border-[#FCEE0A]/50 bg-[#FCEE0A]/10 px-3 py-1 font-mono text-xs font-bold text-[#FCEE0A]">
            HTTP 409 — PERCOBAAN SUDAH TERKUNCI
        </span>
        <h1 class="mt-4 font-hud text-2xl font-bold text-[#F3F4F6]">
            Skenario {{ $skenario->kode_skenario }} Sudah Dikerjakan
        </h1>
        <p class="mt-2 text-sm leading-relaxed text-[#9CA3B8]">
            Sesuai protokol pengukuran penelitian SecurLab, setiap skenario simulasi hanya mengizinkan <strong class="text-[#F3F4F6]">1 kali pengiriman jawaban</strong>. Anda tetap dapat meninjau umpan balik dalam mode baca saja.
        </p>
        <div class="mt-6">
            <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
               class="cp-btn-primary inline-flex min-h-[44px] items-center justify-center px-6 py-2.5 text-sm">
                BUKA MODE BACA SAJA →
            </a>
        </div>
    </div>
</div>
@endsection
