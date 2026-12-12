@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH PERTANYAAN KAB' : 'TAMBAH PERTANYAAN KAB',
])

@section('konten')
<div class="max-w-3xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.pertanyaan-kab.update', $pertanyaanKab) : route('admin.pertanyaan-kab.store') }}"
          data-submit-lock
          class="cp-panel rounded-sm p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kode Butir</label>
                <input type="text" name="kode_butir" value="{{ old('kode_butir', $pertanyaanKab->kode_butir) }}" required
                       placeholder="K1 / A1 / B1"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm uppercase text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Dimensi KAB</label>
                <select name="dimensi" required class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                    @foreach (['knowledge' => 'Knowledge', 'attitude' => 'Attitude', 'behavior' => 'Behavior'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('dimensi', $pertanyaanKab->dimensi) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Urutan</label>
                <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $pertanyaanKab->urutan) }}" required
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Pilar Kategori Ancaman (Boleh NULL)</label>
                <select name="kategori_ancaman_id" class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                    <option value="">— Umum / Lintas Kategori (NULL) —</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected((int) old('kategori_ancaman_id', $pertanyaanKab->kategori_ancaman_id) === $kat->id)>
                            {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Area Fokus HAIS-Q</label>
                <input type="text" name="area_fokus_haisq" value="{{ old('area_fokus_haisq', $pertanyaanKab->area_fokus_haisq) }}"
                       placeholder="Contoh: Password Mgmt / Internet Use"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3 rounded-sm border border-white/10 bg-[#090A0F] p-4">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#00F0FF]">Tipe Jawaban</label>
                <select name="tipe_jawaban" class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#12141E] px-3 py-2 text-xs font-mono text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                    <option value="objektif_bs" @selected(old('tipe_jawaban', $pertanyaanKab->tipe_jawaban) === 'objektif_bs')>objektif_bs (Benar/Salah)</option>
                    <option value="likert_5" @selected(old('tipe_jawaban', $pertanyaanKab->tipe_jawaban) === 'likert_5')>likert_5 (Skala 1–5)</option>
                </select>
            </div>

            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kunci Objektif (Khusus B/S)</label>
                @php
                    $kunciLama = old('kunci_benar', $pertanyaanKab->kunci_benar !== null ? ($pertanyaanKab->kunci_benar ? '1' : '0') : '1');
                @endphp
                <select name="kunci_benar" class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#12141E] px-3 py-2 text-xs font-mono text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                    <option value="1" @selected((string) $kunciLama === '1')>BENAR (1)</option>
                    <option value="0" @selected((string) $kunciLama === '0')>SALAH (0)</option>
                </select>
            </div>

            <div class="flex items-end">
                <label class="inline-flex min-h-[44px] items-center gap-2.5 text-xs text-[#FCEE0A] cursor-pointer">
                    <input type="checkbox" name="skor_terbalik" value="1" @checked(old('skor_terbalik', $pertanyaanKab->skor_terbalik))
                           class="h-4 w-4 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                    <span>Reverse-Coded (6 − Nilai)</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Teks Pernyataan Resmi</label>
            <textarea name="teks_pertanyaan" rows="4" required
                      class="mt-1.5 w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ old('teks_pertanyaan', $pertanyaanKab->teks_pertanyaan) }}</textarea>
        </div>

        <label class="inline-flex min-h-[44px] items-center gap-2.5 text-sm text-[#F3F4F6] cursor-pointer">
            <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $pertanyaanKab->status_aktif))
                   class="h-4 w-4 rounded-sm border-white/25 bg-[#090A0F] text-[#FCEE0A]">
            <span>Aktif dalam kuesioner Pre-Test, Post-Test, &amp; Retensi</span>
        </label>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.pertanyaan-kab.index') }}" class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">← BATAL</a>
            <button type="submit" class="cp-btn-primary min-h-[44px] px-6 py-2.5 text-xs cursor-pointer">
                SIMPAN PERTANYAAN
            </button>
        </div>
    </form>
</div>
@endsection
