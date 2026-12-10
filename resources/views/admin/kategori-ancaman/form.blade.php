@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH KATEGORI ANCAMAN' : 'TAMBAH KATEGORI ANCAMAN',
])

@section('konten')
<div class="max-w-2xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.kategori-ancaman.update', $kategoriAncaman) : route('admin.kategori-ancaman.store') }}"
          class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="block font-mono text-xs text-slate-300">KODE KATEGORI</label>
                <input type="text" name="kode_kategori" value="{{ old('kode_kategori', $kategoriAncaman->kode_kategori) }}" required
                       placeholder="SANDI"
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm uppercase text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-mono text-xs text-slate-300">NAMA KATEGORI</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategoriAncaman->nama_kategori) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">DESKRIPSI</label>
            <textarea name="deskripsi" rows="4" required
                      class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('deskripsi', $kategoriAncaman->deskripsi) }}</textarea>
        </div>

        <div class="w-36">
            <label class="block font-mono text-xs text-slate-300">URUTAN TAMPIL</label>
            <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $kategoriAncaman->urutan) }}" required
                   class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.kategori-ancaman.index') }}" class="font-mono text-xs text-slate-400 hover:text-slate-200">← BATAL</a>
            <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition cursor-pointer">
                SIMPAN KATEGORI
            </button>
        </div>
    </form>
</div>
@endsection
