@extends('layouts.admin', [
    'judulHalaman' => 'MASTER SKENARIO SIMULASI 2D',
    'subjudulHalaman' => 'Kelola skenario sandbox interaktif beserta 3–4 opsi tindakan',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.skenario-simulasi.create') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
            + TAMBAH SKENARIO
        </a>
    </div>

    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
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
                <tbody class="divide-y divide-white/10">
                    @foreach ($daftarSkenario as $skenario)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-[#00F0FF]">{{ $skenario->kode_skenario }}</td>
                            <td class="px-5 py-4 font-medium text-[#F3F4F6]">{{ $skenario->judul_skenario }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-[#F3F4F6]">{{ $skenario->kategoriAncaman?->kode_kategori }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-[#9CA3B8]">{{ $skenario->tipe_tampilan }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $skenario->opsi_simulasi_count }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="rounded-sm border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $skenario->status_aktif ? 'border-[#00E599]/40 bg-[#00E599]/10 text-[#00E599]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }}">
                                    {{ $skenario->status_aktif ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.skenario-simulasi.edit', $skenario) }}" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#00F0FF]/40 px-3 py-1 font-mono text-xs text-[#00F0FF] hover:bg-[#00F0FF]/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.skenario-simulasi.destroy', $skenario) }}" onsubmit="return confirm('Hapus skenario simulasi ini?')">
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
