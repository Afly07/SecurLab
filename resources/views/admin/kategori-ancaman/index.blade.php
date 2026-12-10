@extends('layouts.admin', [
    'judulHalaman' => 'MASTER KATEGORI ANCAMAN',
    'subjudulHalaman' => 'Kelola 3 pilar ancaman utama sistem SecurLab',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.kategori-ancaman.create') }}" class="rounded-xl bg-cyan-500 px-4 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
            + TAMBAH KATEGORI
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-900/90">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 bg-slate-950/70 font-mono text-xs text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">URUT</th>
                        <th class="px-5 py-3.5">KODE</th>
                        <th class="px-5 py-3.5">NAMA KATEGORI</th>
                        <th class="px-5 py-3.5 text-center">MODUL</th>
                        <th class="px-5 py-3.5 text-center">SKENARIO</th>
                        <th class="px-5 py-3.5 text-center">KAB</th>
                        <th class="px-5 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach ($daftarKategori as $kat)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $kat->urutan }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-cyan-400">{{ $kat->kode_kategori }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-100">{{ $kat->nama_kategori }}</p>
                                <p class="mt-0.5 text-xs text-slate-400 line-clamp-1">{{ $kat->deskripsi }}</p>
                            </td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $kat->modul_edukasi_count }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $kat->skenario_simulasi_count }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $kat->pertanyaan_kab_count }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.kategori-ancaman.edit', $kat) }}" class="rounded-lg border border-cyan-500/40 px-3 py-1 font-mono text-xs text-cyan-300 hover:bg-cyan-500/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.kategori-ancaman.destroy', $kat) }}" onsubmit="return confirm('Hapus kategori ancaman ini?')">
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
