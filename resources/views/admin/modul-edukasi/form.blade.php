@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH MODUL EDUKASI' : 'TAMBAH MODUL EDUKASI',
])

@section('konten')
<div class="max-w-4xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.modul-edukasi.update', $modulEdukasi) : route('admin.modul-edukasi.store') }}"
          class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block font-mono text-xs text-slate-300">KATEGORI ANCAMAN</label>
                <select name="kategori_ancaman_id" required class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected((int) old('kategori_ancaman_id', $modulEdukasi->kategori_ancaman_id) === $kat->id)>
                            {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono text-xs text-slate-300">ESTIMASI (MENIT)</label>
                    <input type="number" name="estimasi_menit" min="1" max="120" value="{{ old('estimasi_menit', $modulEdukasi->estimasi_menit) }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-xs text-slate-300">URUTAN</label>
                    <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $modulEdukasi->urutan) }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block font-mono text-xs text-slate-300">JUDUL MODUL</label>
                <input type="text" name="judul_modul" value="{{ old('judul_modul', $modulEdukasi->judul_modul) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-xs text-slate-300">SLUG URL (KOSONGKAN UNTUK OTOMATIS)</label>
                <input type="text" name="slug" value="{{ old('slug', $modulEdukasi->slug) }}"
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">RINGKASAN SINGKAT</label>
            <textarea name="ringkasan" rows="2" required
                      class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('ringkasan', $modulEdukasi->ringkasan) }}</textarea>
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">KONTEN MATERI (MENDUKUNG MARKDOWN)</label>
            <textarea name="konten_materi" rows="10" required
                      class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('konten_materi', $modulEdukasi->konten_materi) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-200 cursor-pointer">
            <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $modulEdukasi->status_aktif))
                   class="rounded border-slate-700 bg-slate-950 text-cyan-500">
            <span>Tampilkan modul sebagai aktif bagi mahasiswa</span>
        </label>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.modul-edukasi.index') }}" class="font-mono text-xs text-slate-400 hover:text-slate-200">← BATAL</a>
            <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition cursor-pointer">
                SIMPAN MODUL
            </button>
        </div>
    </form>
</div>
@endsection
