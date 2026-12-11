@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH MODUL EDUKASI' : 'TAMBAH MODUL EDUKASI',
])

@section('konten')
<div class="max-w-4xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.modul-edukasi.update', $modulEdukasi) : route('admin.modul-edukasi.store') }}"
          data-submit-lock
          class="cp-panel rounded-sm p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kategori Ancaman</label>
                <select name="kategori_ancaman_id" required class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected((int) old('kategori_ancaman_id', $modulEdukasi->kategori_ancaman_id) === $kat->id)>
                            {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Estimasi (Menit)</label>
                    <input type="number" name="estimasi_menit" min="1" max="120" value="{{ old('estimasi_menit', $modulEdukasi->estimasi_menit) }}" required
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Urutan</label>
                    <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $modulEdukasi->urutan) }}" required
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                </div>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Judul Modul</label>
                <input type="text" name="judul_modul" value="{{ old('judul_modul', $modulEdukasi->judul_modul) }}" required
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Slug URL (Kosongkan Untuk Otomatis)</label>
                <input type="text" name="slug" value="{{ old('slug', $modulEdukasi->slug) }}"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Ringkasan Singkat</label>
            <textarea name="ringkasan" rows="2" required
                      class="mt-1.5 w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ old('ringkasan', $modulEdukasi->ringkasan) }}</textarea>
        </div>

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Konten Materi (Mendukung Markdown &amp; Blockquote Riset)</label>
            <textarea name="konten_materi" rows="12" required
                      class="mt-1.5 w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ old('konten_materi', $modulEdukasi->konten_materi) }}</textarea>
        </div>

        <label class="inline-flex min-h-[44px] items-center gap-2.5 text-sm text-[#F3F4F6] cursor-pointer">
            <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $modulEdukasi->status_aktif))
                   class="h-4 w-4 rounded-sm border-white/25 bg-[#090A0F] text-[#FCEE0A]">
            <span>Tampilkan modul sebagai aktif bagi mahasiswa</span>
        </label>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.modul-edukasi.index') }}" class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">← BATAL</a>
            <button type="submit" class="cp-btn-primary min-h-[44px] px-6 py-2.5 text-xs cursor-pointer">
                SIMPAN MODUL
            </button>
        </div>
    </form>
</div>
@endsection
