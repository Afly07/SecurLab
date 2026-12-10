@extends('layouts.admin', [
    'judulHalaman' => 'MASTER SKENARIO SIMULASI 2D',
    'subjudulHalaman' => 'Kelola skenario sandbox interaktif beserta 3–4 opsi tindakan',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.skenario-simulasi.create') }}" class="rounded-xl bg-cyan-500 px-4 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
            + TAMBAH SKENARIO
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-900/90">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 bg-slate-950/70 font-mono text-xs text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">KODE</th>
                        <th class="px-5 py-3.5">JUDUL SKENARIO</th>
                        <th class="px-5 py-3.5">PILAR</th>
                        <th class="px-5 py-3.5">TIPE 2D</th>
                        <th class="px-5 py-3.5 text-center">OPSI</th>
                        <th class="px-5 py-3.5 text-center">STATUS</th>
                        <th class="px-5 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach ($daftarSkenario as $skenario)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-cyan-400">{{ $skenario->kode_skenario }}</td>
                            <td class="px-5 py-4 font-medium text-slate-100">{{ $skenario->judul_skenario }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-300">{{ $skenario->kategoriAncaman?->kode_kategori }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $skenario->tipe_tampilan }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $skenario->opsi_simulasi_count }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] {{ $skenario->status_aktif ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-400' }}">
                                    {{ $skenario->status_aktif ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.skenario-simulasi.edit', $skenario) }}" class="rounded-lg border border-cyan-500/40 px-3 py-1 font-mono text-xs text-cyan-300 hover:bg-cyan-500/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.skenario-simulasi.destroy', $skenario) }}" onsubmit="return confirm('Hapus skenario simulasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-500/40 px-3 py-1 font-mono text-xs text-rose-300 hover:bg-rose-500/15 cursor-pointer">
                                            HAPUS
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
