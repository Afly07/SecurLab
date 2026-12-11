@extends('layouts.admin', [
    'judulHalaman' => 'MASTER DATA MAHASISWA',
    'subjudulHalaman' => 'Kelola akun partisipan mahasiswa Program Studi Sistem Informasi',
])

@section('konten')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.mahasiswa.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama / NIM / email..."
                   class="min-h-[44px] rounded-sm border border-white/15 bg-[#12141E] px-3.5 py-2 text-xs text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            <select name="angkatan" class="min-h-[44px] rounded-sm border border-white/15 bg-[#12141E] px-3 py-2 font-mono text-xs tabular-nums text-[#F3F4F6]">
                <option value="">Semua Angkatan</option>
                @foreach ($daftarAngkatan as $th)
                    <option value="{{ $th }}" @selected((string) $angkatan === (string) $th)>{{ $th }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-4 py-2 font-mono text-xs font-bold text-[#00F0FF] hover:bg-[#00F0FF]/20 cursor-pointer">
                FILTER
            </button>
        </form>

        <a href="{{ route('admin.mahasiswa.create') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
            + TAMBAH MAHASISWA
        </a>
    </div>

    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
                    <tr>
                        <th class="px-5 py-3.5">NIM</th>
                        <th class="px-5 py-3.5">NAMA &amp; EMAIL</th>
                        <th class="px-5 py-3.5 text-center">ANGKATAN</th>
                        <th class="px-5 py-3.5 text-center">JK</th>
                        <th class="px-5 py-3.5 text-center">SIMULASI</th>
                        <th class="px-5 py-3.5 text-center">SKOR SUS</th>
                        <th class="px-5 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($daftarMahasiswa as $mhs)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-4 font-mono text-xs font-bold tabular-nums text-[#00F0FF]">{{ $mhs->nim }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#F3F4F6]">{{ $mhs->nama }}</p>
                                <p class="font-mono text-[11px] text-[#9CA3B8]">{{ $mhs->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $mhs->angkatan }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-[#F3F4F6]">{{ $mhs->jenis_kelamin }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs tabular-nums text-[#F3F4F6]">{{ $mhs->riwayat_simulasi_count }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs font-bold tabular-nums text-[#00E599]">
                                {{ $mhs->evaluasiSus ? number_format($mhs->evaluasiSus->skor_sus, 1) : '—' }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.mahasiswa.edit', $mhs) }}" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#00F0FF]/40 px-3 py-1 font-mono text-xs text-[#00F0FF] hover:bg-[#00F0FF]/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.mahasiswa.destroy', $mhs) }}" onsubmit="return confirm('Hapus akun mahasiswa ini beserta seluruh riwayatnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#FF003C]/50 px-3 py-1 font-mono text-xs text-[#FF003C] hover:bg-[#FF003C]/15 cursor-pointer">
                                            HAPUS
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center font-mono text-xs text-[#9CA3B8]">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $daftarMahasiswa->links() }}
    </div>
</div>
@endsection
