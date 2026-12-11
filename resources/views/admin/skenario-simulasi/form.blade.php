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
          data-submit-lock
          class="space-y-6">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div class="cp-panel rounded-sm p-6 space-y-5">
            <h2 class="font-hud text-xl font-bold text-[#F3F4F6]">INFORMASI UTAMA SKENARIO</h2>

            <div class="grid gap-4 sm:grid-cols-4">
                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kode Skenario</label>
                    <input type="text" name="kode_skenario" value="{{ old('kode_skenario', $skenarioSimulasi->kode_skenario) }}" required
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm uppercase text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kategori Ancaman</label>
                    <select name="kategori_ancaman_id" required class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat->id }}" @selected((int) old('kategori_ancaman_id', $skenarioSimulasi->kategori_ancaman_id) === $kat->id)>
                                {{ $kat->kode_kategori }} — {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Tipe Tampilan 2D</label>
                    <select name="tipe_tampilan" required class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-xs text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                        @foreach (['pesan_chat' => 'pesan_chat', 'halaman_login' => 'halaman_login', 'uji_sandi' => 'uji_sandi', 'privasi_akun' => 'privasi_akun'] as $nilai => $teks)
                            <option value="{{ $nilai }}" @selected(old('tipe_tampilan', $skenarioSimulasi->tipe_tampilan) === $nilai)>{{ $teks }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-3">
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Judul Skenario</label>
                    <input type="text" name="judul_skenario" value="{{ old('judul_skenario', $skenarioSimulasi->judul_skenario) }}" required
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Urutan</label>
                    <input type="number" name="urutan" min="1" max="255" value="{{ old('urutan', $skenarioSimulasi->urutan) }}" required
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Pengirim Tiruan (Opsional)</label>
                    <input type="text" name="pengirim_tiruan" value="{{ old('pengirim_tiruan', $skenarioSimulasi->pengirim_tiruan) }}"
                           placeholder="Contoh: +62 813-xxxx (Admin Beasiswa)"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">URL / Berkas Tiruan (Opsional)</label>
                    <input type="text" name="url_tiruan" value="{{ old('url_tiruan', $skenarioSimulasi->url_tiruan) }}"
                           placeholder="Contoh: https://simak-radenfatah.xyz/login"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-xs text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Narasi Kasus</label>
                <textarea name="narasi_kasus" rows="3" required
                          class="mt-1.5 w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ old('narasi_kasus', $skenarioSimulasi->narasi_kasus) }}</textarea>
            </div>

            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Catatan Indikator Ancaman &amp; Saluran Lapor</label>
                <textarea name="catatan_indikator" rows="2" required
                          class="mt-1.5 w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ old('catatan_indikator', $skenarioSimulasi->catatan_indikator) }}</textarea>
            </div>

            <label class="inline-flex min-h-[44px] items-center gap-2.5 text-sm text-[#F3F4F6] cursor-pointer">
                <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $skenarioSimulasi->status_aktif))
                       class="h-4 w-4 rounded-sm border-white/25 bg-[#090A0F] text-[#FCEE0A]">
                <span>Status Skenario Aktif</span>
            </label>
        </div>

        <!-- Input Dinamis 3 - 4 Opsi Jawaban -->
        <div class="cp-panel rounded-sm p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-hud text-xl font-bold text-[#F3F4F6]">DAFTAR OPSI TINDAKAN (3 – 4 OPSI)</h2>
                    <p class="text-xs text-[#9CA3B8]">Pilih tepat satu opsi sebagai jawaban paling benar beserta bobot skor (0–100).</p>
                </div>
                <button type="button" id="tombol-tambah-opsi"
                        class="min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-4 py-2 font-mono text-xs font-bold text-[#00F0FF] hover:bg-[#00F0FF]/20 cursor-pointer">
                    + TAMBAH OPSI KE-4
                </button>
            </div>

            <div id="wadah-opsi-dinamis" class="space-y-4">
                @foreach (array_values($opsiData) as $idx => $op)
                    @php
                        $huruf = ['A', 'B', 'C', 'D'][$idx] ?? chr(65 + $idx);
                    @endphp
                    <div data-baris-opsi class="rounded-sm border border-white/10 bg-[#090A0F] p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span data-badge-label class="rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-1 font-mono text-xs font-bold text-[#00F0FF]">
                                    OPSI {{ $huruf }}
                                </span>
                                <input type="hidden" data-input-label data-field="label_opsi" name="opsi[{{ $idx }}][label_opsi]" value="{{ $huruf }}">

                                <label class="inline-flex min-h-[36px] items-center gap-2 text-xs text-[#00E599] cursor-pointer">
                                    <input type="radio" data-radio-benar name="indeks_benar" value="{{ $idx }}"
                                           @checked($indeksBenarTerpilih === $idx)
                                           class="h-4 w-4 border-white/25 bg-[#12141E] text-[#00E599]">
                                    <span>Tandai sebagai Opsi Benar Utama</span>
                                </label>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs text-[#9CA3B8]">SKOR:</span>
                                    <input type="number" data-field="bobot_skor" name="opsi[{{ $idx }}][bobot_skor]"
                                           min="0" max="100" value="{{ $op['bobot_skor'] ?? 0 }}" required
                                           class="min-h-[38px] w-20 rounded-sm border border-white/15 bg-[#12141E] px-2.5 py-1 font-mono text-xs tabular-nums text-[#F3F4F6]">
                                </div>
                                <button type="button" data-hapus-opsi class="min-h-[36px] rounded-sm border border-[#FF003C]/50 px-2.5 py-1 font-mono text-[11px] text-[#FF003C] hover:bg-[#FF003C]/15 cursor-pointer">
                                    HAPUS
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block font-mono text-[11px] uppercase text-[#9CA3B8]">Teks Tindakan</label>
                            <input type="text" data-field="teks_tindakan" name="opsi[{{ $idx }}][teks_tindakan]"
                                   value="{{ $op['teks_tindakan'] ?? '' }}" required
                                   class="mt-1 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#12141E] px-3 py-2 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-mono text-[11px] uppercase text-[#9CA3B8]">Penjelasan Umpan Balik</label>
                            <textarea data-field="penjelasan_umpan_balik" name="opsi[{{ $idx }}][penjelasan_umpan_balik]" rows="2" required
                                      class="mt-1 w-full rounded-sm border border-white/15 bg-[#12141E] px-3 py-2 text-xs text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">{{ $op['penjelasan_umpan_balik'] ?? '' }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.skenario-simulasi.index') }}" class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">← BATAL</a>
            <button type="submit" class="cp-btn-primary min-h-[44px] px-6 py-2.5 text-xs cursor-pointer">
                SIMPAN SKENARIO &amp; OPSI
            </button>
        </div>
    </form>
</div>
@endsection
