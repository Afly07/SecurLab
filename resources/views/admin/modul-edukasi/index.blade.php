@extends('layouts.admin', [
    'judulHalaman' => 'MASTER MODUL EDUKASI',
    'subjudulHalaman' => 'Kelola materi pembelajaran micro-learning berbasis referensi ilmiah',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.modul-edukasi.create') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
            + TAMBAH MODUL EDUKASI
        </a>
    </div>

    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
                    <tr>
                        <th class="px-5 py-3.5">URUT</th>
                        <th class="px-5 py-3.5">PILAR</th>
                        <th class="px-5 py-3.5">JUDUL MODUL</th>
                        <th class="px-5 py-3.5 text-center">ESTIMASI</th>
                        <th class="px-5 py-3.5 text-center">STATUS</th>
                        <th class="px-5 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($daftarModul as $modul)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-4 font-mono text-xs tabular-nums text-[#9CA3B8]">{{ $modul->urutan }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-[#00F0FF]">{{ $modul->kategoriAncaman?->kode_kategori }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#F3F4F6]">{{ $modul->judul_modul }}</p>
                                <p class="font-mono text-[11px] text-[#9CA3B8]">/{{ $modul->slug }}</p>
                            </td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $modul->estimasi_menit }} mnt</td>
                            <td class="px-5 py-4 text-center">
                                <span class="rounded-sm border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $modul->status_aktif ? 'border-[#00E599]/40 bg-[#00E599]/10 text-[#00E599]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }}">
                                    {{ $modul->status_aktif ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.modul-edukasi.edit', $modul) }}" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#00F0FF]/40 px-3 py-1 font-mono text-xs text-[#00F0FF] hover:bg-[#00F0FF]/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.modul-edukasi.destroy', $modul) }}" onsubmit="return confirm('Hapus modul edukasi ini?')">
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
