@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH KATEGORI ANCAMAN' : 'TAMBAH KATEGORI ANCAMAN',
])

@section('konten')
<div class="max-w-2xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.kategori-ancaman.update', $kategoriAncaman) : route('admin.kategori-ancaman.store') }}"
          data-submit-lock
          class="cp-panel rounded-sm p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kode Kategori</label>
                <input type="text" name="kode_kategori" value="{{ old('kode_kategori', $kategoriAncaman->kode_kategori) }}" required
                       placeholder="SANDI"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm uppercase text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategoriAncaman->nama_kategori) }}" required
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Deskripsi</label>
            <textarea name="deskripsi" rows="4" required
                      class="mt-1.5 w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ old('deskripsi', $kategoriAncaman->deskripsi) }}</textarea>
        </div>

        <div class="w-36">
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Urutan Tampil</label>
            <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $kategoriAncaman->urutan) }}" required
                   class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.kategori-ancaman.index') }}" class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">← BATAL</a>
            <button type="submit" class="cp-btn-primary min-h-[44px] px-6 py-2.5 text-xs cursor-pointer">
                SIMPAN KATEGORI
            </button>
        </div>
    </form>
</div>
@endsection
