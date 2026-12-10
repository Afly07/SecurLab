@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH SKENARIO SIMULASI' : 'TAMBAH SKENARIO SIMULASI',
])

@section('konten')
@php
    $opsiData = old('opsi', $daftarOpsiForm);
    $indeksBenarTerpilih = (int) old('indeks_benar', $indeksBenarAwal);
@endphp

<div class="max-w-5xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.skenario-simulasi.update', $skenarioSimulasi) : route('admin.skenario-simulasi.store') }}"
          class="space-y-6">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 space-y-5">
            <h2 class="font-mono text-sm font-bold tracking-wider text-cyan-400">INFORMASI UTAMA SKENARIO</h2>

            <div class="grid gap-4 sm:grid-cols-4">
                <div>
                    <label class="block font-mono text-xs text-slate-300">KODE SKENARIO</label>
                    <input type="text" name="kode_skenario" value="{{ old('kode_skenario', $skenarioSimulasi->kode_skenario) }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm uppercase text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-mono text-xs text-slate-300">KATEGORI ANCAMAN</label>
                    <select name="kategori_ancaman_id" required class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat->id }}" @selected((int) old('kategori_ancaman_id', $skenarioSimulasi->kategori_ancaman_id) === $kat->id)>
                                {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-xs text-slate-300">TIPE TAMPILAN 2D</label>
                    <select name="tipe_tampilan" required class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-xs text-slate-100 focus:border-cyan-400 focus:outline-none">
                        @foreach (['pesan_chat' => 'pesan_chat', 'halaman_login' => 'halaman_login', 'uji_sandi' => 'uji_sandi', 'privasi_akun' => 'privasi_akun'] as $nilai => $teks)
                            <option value="{{ $nilai }}" @selected(old('tipe_tampilan', $skenarioSimulasi->tipe_tampilan) === $nilai)>{{ $teks }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-3">
                    <label class="block font-mono text-xs text-slate-300">JUDUL SKENARIO</label>
                    <input type="text" name="judul_skenario" value="{{ old('judul_skenario', $skenarioSimulasi->judul_skenario) }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-xs text-slate-300">URUTAN</label>
                    <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $skenarioSimulasi->urutan) }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block font-mono text-xs text-slate-300">PENGIRIM TIRUAN (OPSIONAL)</label>
                    <input type="text" name="pengirim_tiruan" value="{{ old('pengirim_tiruan', $skenarioSimulasi->pengirim_tiruan) }}"
                           placeholder="Contoh: +62 813-xxxx (Admin Beasiswa)"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-xs text-slate-300">URL / BERKAS TIRUAN (OPSIONAL)</label>
                    <input type="text" name="url_tiruan" value="{{ old('url_tiruan', $skenarioSimulasi->url_tiruan) }}"
                           placeholder="Contoh: https://siakad-radenfatah.xyz/login"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 font-mono text-xs text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-mono text-xs text-slate-300">NARASI KASUS</label>
                <textarea name="narasi_kasus" rows="3" required
                          class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('narasi_kasus', $skenarioSimulasi->narasi_kasus) }}</textarea>
            </div>

            <div>
                <label class="block font-mono text-xs text-slate-300">CATATAN INDIKATOR ANCAMAN</label>
                <textarea name="catatan_indikator" rows="2" required
                          class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('catatan_indikator', $skenarioSimulasi->catatan_indikator) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-200 cursor-pointer">
                <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $skenarioSimulasi->status_aktif))
                       class="rounded border-slate-700 bg-slate-950 text-cyan-500">
                <span>Status Skenario Aktif</span>
            </label>
        </div>

        <!-- Input Dinamis 3 - 4 Opsi Jawaban -->
        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-mono text-sm font-bold tracking-wider text-cyan-400">DAFTAR OPSI TINDAKAN (3 – 4 OPSI)</h2>
                    <p class="text-xs text-slate-400">Pilih tepat satu opsi sebagai jawaban paling benar beserta bobot skor (0–100).</p>
                </div>
                <button type="button" id="tombol-tambah-opsi"
                        class="rounded-xl border border-cyan-500/40 bg-cyan-500/15 px-3.5 py-2 font-mono text-xs font-bold text-cyan-300 hover:bg-cyan-500/25 cursor-pointer">
                    + TAMBAH OPSI KE-4
                </button>
            </div>

            <div id="wadah-opsi-dinamis" class="space-y-4">
                @foreach (array_values($opsiData) as $idx => $op)
                    @php
                        $huruf = ['A', 'B', 'C', 'D'][$idx] ?? chr(65 + $idx);
                    @endphp
                    <div data-baris-opsi class="rounded-xl border border-slate-800 bg-slate-950/90 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span data-badge-label class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-1 font-mono text-xs font-bold text-cyan-400">
                                    OPSI {{ $huruf }}
                                </span>
                                <input type="hidden" data-input-label data-field="label_opsi" name="opsi[{{ $idx }}][label_opsi]" value="{{ $huruf }}">

                                <label class="inline-flex items-center gap-2 text-xs text-emerald-300 cursor-pointer">
                                    <input type="radio" data-radio-benar name="indeks_benar" value="{{ $idx }}"
                                           @checked($indeksBenarTerpilih === $idx)
                                           class="border-slate-700 bg-slate-900 text-emerald-500">
                                    <span>Tandai sebagai Opsi Benar Utama</span>
                                </label>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs text-slate-400">SKOR:</span>
                                    <input type="number" data-field="bobot_skor" name="opsi[{{ $idx }}][bobot_skor]"
                                           min="0" max="100" value="{{ $op['bobot_skor'] ?? 0 }}" required
                                           class="w-20 rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1 font-mono text-xs text-slate-100">
                                </div>
                                <button type="button" data-hapus-opsi class="rounded-lg border border-rose-500/40 px-2.5 py-1 font-mono text-[11px] text-rose-300 hover:bg-rose-500/15 cursor-pointer">
                                    HAPUS
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block font-mono text-[11px] text-slate-400">TEKS TINDAKAN</label>
                            <input type="text" data-field="teks_tindakan" name="opsi[{{ $idx }}][teks_tindakan]"
                                   value="{{ $op['teks_tindakan'] ?? '' }}" required
                                   class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-mono text-[11px] text-slate-400">PENJELASAN UMPAN BALIK</label>
                            <textarea data-field="penjelasan_umpan_balik" name="opsi[{{ $idx }}][penjelasan_umpan_balik]" rows="2" required
                                      class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-slate-200 focus:border-cyan-400 focus:outline-none">{{ $op['penjelasan_umpan_balik'] ?? '' }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.skenario-simulasi.index') }}" class="font-mono text-xs text-slate-400 hover:text-slate-200">← BATAL</a>
            <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-3 font-mono text-xs font-bold tracking-wider text-slate-950 hover:bg-cyan-400 transition cursor-pointer">
                SIMPAN SKENARIO & OPSI
            </button>
        </div>
    </form>
</div>
@endsection
