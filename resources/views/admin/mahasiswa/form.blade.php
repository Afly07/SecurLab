@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH AKUN MAHASISWA' : 'TAMBAH AKUN MAHASISWA',
])

@section('konten')
<div class="max-w-2xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.mahasiswa.update', $mahasiswa) : route('admin.mahasiswa.store') }}"
          class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div>
            <label class="block font-mono text-xs text-slate-300">NAMA LENGKAP</label>
            <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required
                   class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">EMAIL KAMPUS (@radenfatah.ac.id)</label>
            <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" required
                   class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block font-mono text-xs text-slate-300">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-xs text-slate-300">ANGKATAN</label>
                <input type="number" name="angkatan" min="2018" max="2030" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-xs text-slate-300">JENIS KELAMIN</label>
                <select name="jenis_kelamin" required class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                    <option value="L" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'P')>Perempuan (P)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">
                KATA SANDI {{ $modeEdit ? '(KOSONGKAN JIKA TIDAK DIUBAH)' : '(MIN. 8 KARAKTER)' }}
            </label>
            <input type="password" name="password" {{ $modeEdit ? '' : 'required' }}
                   class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.mahasiswa.index') }}" class="font-mono text-xs text-slate-400 hover:text-slate-200">← BATAL</a>
            <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition cursor-pointer">
                SIMPAN MAHASISWA
            </button>
        </div>
    </form>
</div>
@endsection
