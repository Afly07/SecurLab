@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH PERTANYAAN KAB' : 'TAMBAH PERTANYAAN KAB',
])

@section('konten')
<div class="max-w-3xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.pertanyaan-kab.update', $pertanyaanKab) : route('admin.pertanyaan-kab.store') }}"
          class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block font-mono text-xs text-slate-300">KODE BUTIR</label>
                <input type="text" name="kode_butir" value="{{ old('kode_butir', $pertanyaanKab->kode_butir) }}" required
                       placeholder="K1 / A5 / B1"
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm uppercase text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-xs text-slate-300">DIMENSI KAB</label>
                <select name="dimensi" required class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                    @foreach (['knowledge' => 'Knowledge', 'attitude' => 'Attitude', 'behavior' => 'Behavior'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('dimensi', $pertanyaanKab->dimensi) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-mono text-xs text-slate-300">URUTAN</label>
                <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $pertanyaanKab->urutan) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">PILAR KATEGORI ANCAMAN (BOLEH UMUM / NULL)</label>
            <select name="kategori_ancaman_id" class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                <option value="">— Umum / Lintas Kategori (NULL) —</option>
                @foreach ($daftarKategori as $kat)
                    <option value="{{ $kat->id }}" @selected((int) old('kategori_ancaman_id', $pertanyaanKab->kategori_ancaman_id) === $kat->id)>
                        {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-mono text-xs text-slate-300">TEKS PERNYATAAN SKALA LIKERT</label>
            <textarea name="teks_pertanyaan" rows="4" required
                      class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('teks_pertanyaan', $pertanyaanKab->teks_pertanyaan) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-200 cursor-pointer">
            <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $pertanyaanKab->status_aktif))
                   class="rounded border-slate-700 bg-slate-950 text-cyan-500">
            <span>Aktif dalam kuesioner Pre-Test & Post-Test</span>
        </label>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.pertanyaan-kab.index') }}" class="font-mono text-xs text-slate-400 hover:text-slate-200">← BATAL</a>
            <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition cursor-pointer">
                SIMPAN PERTANYAAN
            </button>
        </div>
    </form>
</div>
@endsection
