@extends('layouts.admin', [
    'judulHalaman' => 'MASTER KATEGORI ANCAMAN',
    'subjudulHalaman' => 'Kelola 3 pilar ancaman utama sistem SecurLab',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.kategori-ancaman.create') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
            + TAMBAH KATEGORI
        </a>
    </div>

    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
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
                <tbody class="divide-y divide-white/10">
                    @foreach ($daftarKategori as $kat)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-4 font-mono text-xs tabular-nums text-[#9CA3B8]">{{ $kat->urutan }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-[#00F0FF]">{{ $kat->kode_kategori }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#F3F4F6]">{{ $kat->nama_kategori }}</p>
                                <p class="mt-0.5 text-xs text-[#9CA3B8] line-clamp-1">{{ $kat->deskripsi }}</p>
                            </td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $kat->modul_edukasi_count }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $kat->skenario_simulasi_count }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $kat->pertanyaan_kab_count }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.kategori-ancaman.edit', $kat) }}" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#00F0FF]/40 px-3 py-1 font-mono text-xs text-[#00F0FF] hover:bg-[#00F0FF]/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.kategori-ancaman.destroy', $kat) }}" onsubmit="return confirm('Hapus kategori ancaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#FF003C]/50 px-3 py-1 font-mono text-xs text-[#FF003C] hover:bg-[#FF003C]/15 cursor-pointer">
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
