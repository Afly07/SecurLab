@extends('layouts.admin', [
    'judulHalaman' => 'MASTER PERTANYAAN KAB (PROPOSAL FINAL-v5)',
    'subjudulHalaman' => 'Kelola tes objektif Benar/Salah (K1–K5), skala Likert & reverse-coded (A1–B5), serta pemetaan Area Fokus HAIS-Q',
])

@section('konten')
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="{{ route('admin.pertanyaan-kab.create') }}" class="cp-btn-primary inline-flex min-h-[44px] items-center px-5 py-2.5 text-xs">
            + TAMBAH BUTIR KAB
        </a>
    </div>

    <div class="cp-panel overflow-hidden rounded-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 border-b border-white/10 bg-[#191C2A] font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">
                    <tr>
                        <th class="px-4 py-3.5">URUT</th>
                        <th class="px-4 py-3.5">KODE</th>
                        <th class="px-4 py-3.5">DIMENSI &amp; TIPE</th>
                        <th class="px-4 py-3.5">AREA HAIS-Q &amp; PILAR</th>
                        <th class="px-4 py-3.5">TEKS PERTANYAAN</th>
                        <th class="px-4 py-3.5 text-center">STATUS</th>
                        <th class="px-4 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($daftarPertanyaan as $butir)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-4 py-4 font-mono text-xs tabular-nums text-[#9CA3B8]">{{ $butir->urutan }}</td>
                            <td class="px-4 py-4 font-mono text-xs font-bold text-[#00F0FF]">{{ $butir->kode_butir }}</td>
                            <td class="px-4 py-4 font-mono text-xs">
                                <span class="block uppercase font-semibold text-[#F3F4F6]">{{ $butir->dimensi }}</span>
                                @if ($butir->tipe_jawaban === 'objektif_bs')
                                    <span class="mt-1 inline-block rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2 py-0.5 text-[10px] text-[#00F0FF]">
                                        B/S (Kunci: {{ $butir->kunci_benar ? 'BENAR' : 'SALAH' }})
                                    </span>
                                @else
                                    <span class="mt-1 inline-block rounded-sm border px-2 py-0.5 text-[10px] {{ $butir->skor_terbalik ? 'border-[#FCEE0A]/50 bg-[#FCEE0A]/10 text-[#FCEE0A]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }}">
                                        LIKERT {{ $butir->skor_terbalik ? '[REVERSE]' : '(+)' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-mono text-xs">
                                <span class="block text-[#F3F4F6]">{{ $butir->area_fokus_haisq ?? '—' }}</span>
                                <span class="text-[11px] text-[#9CA3B8]">{{ $butir->kategoriAncaman?->kode_kategori ?? 'UMUM (NULL)' }}</span>
                            </td>
                            <td class="px-4 py-4 max-w-md text-xs sm:text-sm leading-relaxed text-[#F3F4F6]">{{ $butir->teks_pertanyaan }}</td>
                            <td class="px-4 py-4 text-center">
                                <span class="rounded-sm border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $butir->status_aktif ? 'border-[#00E599]/40 bg-[#00E599]/10 text-[#00E599]' : 'border-white/15 bg-[#090A0F] text-[#9CA3B8]' }}">
                                    {{ $butir->status_aktif ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.pertanyaan-kab.edit', $butir) }}" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#00F0FF]/40 px-3 py-1 font-mono text-xs text-[#00F0FF] hover:bg-[#00F0FF]/15">
                                        UBAH
                                    </a>
                                    <form method="POST" action="{{ route('admin.pertanyaan-kab.destroy', $butir) }}" onsubmit="return confirm('Hapus butir pertanyaan KAB ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-[36px] items-center rounded-sm border border-[#FF003C]/50 px-3 py-1 font-mono text-xs text-[#FF003C] hover:bg-[#FF003C]/15 cursor-pointer">
                                            HAPUS
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
