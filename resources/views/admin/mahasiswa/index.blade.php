@extends('layouts.admin', [
    'judulHalaman' => 'MASTER DATA MAHASISWA',
    'subjudulHalaman' => 'Kelola akun partisipan mahasiswa UIN Raden Fatah Palembang',
])

@section('konten')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.mahasiswa.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama / NIM / email..."
                   class="rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2 text-xs text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
            <select name="angkatan" class="rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-slate-100">
                <option value="">Semua Angkatan</option>
                @foreach ($daftarAngkatan as $th)
                    <option value="{{ $th }}" @selected((string) $angkatan === (string) $th)>{{ $th }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl border border-cyan-500/40 bg-cyan-500/15 px-3.5 py-2 font-mono text-xs text-cyan-300 cursor-pointer">
                FILTER
            </button>
        </form>

        <a href="{{ route('admin.mahasiswa.create') }}" class="rounded-xl bg-cyan-500 px-4 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition">
            + TAMBAH MAHASISWA
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-cyan-500/30 bg-slate-900/90">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 bg-slate-950/70 font-mono text-xs text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">NIM</th>
                        <th class="px-5 py-3.5">NAMA & EMAIL</th>
                        <th class="px-5 py-3.5 text-center">ANGKATAN</th>
                        <th class="px-5 py-3.5 text-center">JK</th>
                        <th class="px-5 py-3.5 text-center">SIMULASI</th>
                        <th class="px-5 py-3.5 text-center">SKOR SUS</th>
                        <th class="px-5 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($daftarMahasiswa as $mhs)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-cyan-400">{{ $mhs->nim }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-100">{{ $mhs->nama }}</p>
                                <p class="font-mono text-[11px] text-slate-400">{{ $mhs->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $mhs->angkatan }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $mhs->jenis_kelamin }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-slate-300">{{ $mhs->riwayat_simulasi_count }}</td>
                            <td class="px-5 py-4 text-center font-mono text-xs text-emerald-400">
                                {{ $mhs->evaluasiSus ? number_format($mhs->evaluasiSus->skor_sus, 1) : '—' }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.mahasiswa.edit', $mhs) }}" class="rounded-lg border border-cyan-500/40 px-3 py-1 font-mono text-xs text-cyan-300 hover:bg-cyan-500/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.mahasiswa.destroy', $mhs) }}" onsubmit="return confirm('Hapus akun mahasiswa ini beserta seluruh riwayatnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-500/40 px-3 py-1 font-mono text-xs text-rose-300 hover:bg-rose-500/15 cursor-pointer">
                                            HAPUS
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center font-mono text-xs text-slate-400">Belum ada data mahasiswa.</td>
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
