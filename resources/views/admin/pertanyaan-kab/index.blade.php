@extends('layouts.admin', [
    'judulHalaman' => 'MASTER PERTANYAAN KAB',
    'subjudulHalaman' => 'Kelola butir instrumen Knowledge, Attitude, dan Behavior (Pre-Test & Post-Test)',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.pertanyaan-kab.create') }}" class="rounded-xl bg-cyan-500 px-4 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
            + TAMBAH BUTIR KAB
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-900/90">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 bg-slate-950/70 font-mono text-xs text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">URUT</th>
                        <th class="px-5 py-3.5">KODE</th>
                        <th class="px-5 py-3.5">DIMENSI</th>
                        <th class="px-5 py-3.5">PILAR</th>
                        <th class="px-5 py-3.5">TEKS PERTANYAAN</th>
                        <th class="px-5 py-3.5 text-center">STATUS</th>
                        <th class="px-5 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach ($daftarPertanyaan as $butir)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $butir->urutan }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-cyan-400">{{ $butir->kode_butir }}</td>
                            <td class="px-5 py-4 font-mono text-xs uppercase text-slate-300">{{ $butir->dimensi }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $butir->kategoriAncaman?->kode_kategori ?? 'UMUM (NULL)' }}</td>
                            <td class="px-5 py-4 text-slate-200 max-w-md">{{ $butir->teks_pertanyaan }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] {{ $butir->status_aktif ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-400' }}">
                                    {{ $butir->status_aktif ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.pertanyaan-kab.edit', $butir) }}" class="rounded-lg border border-cyan-500/40 px-3 py-1 font-mono text-xs text-cyan-300 hover:bg-cyan-500/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.pertanyaan-kab.destroy', $butir) }}" onsubmit="return confirm('Hapus butir pertanyaan KAB ini?')">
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
