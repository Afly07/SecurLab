@extends('layouts.mahasiswa', ['judulHalaman' => $evaluasi ? 'Ringkasan Sesi & Skor SUS' : 'Tahap 5 — Evaluasi SUS'])

@section('konten')
@if ($evaluasi)
    <!-- RINGKASAN SESI LENGKAP SETELAH TAHAP 5 SELESAI -->
    <div class="space-y-8">
        <div class="rounded-2xl border border-emerald-500/40 bg-slate-900/90 p-6 sm:p-8 shadow-xl shadow-emerald-500/10">
            <span class="rounded-full border border-emerald-500/40 bg-emerald-500/10 px-3 py-1 font-mono text-xs font-bold text-emerald-400">
                SELURUH 5 TAHAP TUNTAS ✓
            </span>
            <h1 class="mt-3 font-mono text-2xl font-bold tracking-wider text-slate-100">
                RINGKASAN RAPOR KEAMANAN INFORMASI & SUS
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                Terima kasih atas partisipasi Anda, <strong class="text-slate-200">{{ $mahasiswa->nama }}</strong> (<span class="font-mono text-cyan-400">{{ $mahasiswa->nim }}</span>). Berikut hasil lengkap evaluasi kesadaran KAB, performa simulasi 2D, dan penilaian kegunaan sistem Anda.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-800 bg-slate-950/90 p-4">
                    <p class="font-mono text-[11px] text-slate-400">RATA-RATA PRE-TEST KAB</p>
                    <p class="mt-1 font-mono text-2xl font-bold text-slate-200">{{ number_format($ringkasan['pre_test']['rata_rata'], 1) }}</p>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-950/90 p-4">
                    <p class="font-mono text-[11px] text-slate-400">RATA-RATA POST-TEST KAB</p>
                    @php
                        $selisihKab = $ringkasan['post_test']['rata_rata'] - $ringkasan['pre_test']['rata_rata'];
                    @endphp
                    <div class="mt-1 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-bold text-cyan-400">{{ number_format($ringkasan['post_test']['rata_rata'], 1) }}</span>
                        <span class="font-mono text-xs {{ $selisihKab >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            ({{ $selisihKab >= 0 ? '+' : '' }}{{ number_format($selisihKab, 1) }})
                        </span>
                    </div>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-950/90 p-4">
                    <p class="font-mono text-[11px] text-slate-400">RATA-RATA SIMULASI 2D</p>
                    <p class="mt-1 font-mono text-2xl font-bold text-emerald-400">{{ number_format($ringkasan['rata_simulasi'] ?? 0, 1) }}</p>
                </div>
                <div class="rounded-xl border border-cyan-500/30 bg-slate-950/90 p-4">
                    <p class="font-mono text-[11px] text-slate-400">SKOR SUS & KELAYAKAN</p>
                    <div class="mt-1 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-bold text-cyan-300">{{ number_format($evaluasi->skor_sus, 1) }}</span>
                        <span class="rounded border px-2 py-0.5 font-mono text-[10px] {{ $evaluasi->kategori_kelayakan === 'Acceptable' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : ($evaluasi->kategori_kelayakan === 'Marginal' ? 'border-amber-400/50 bg-amber-500/10 text-amber-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300') }}">
                            {{ $evaluasi->kategori_kelayakan }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Perbandingan Dimensi KAB Pre vs Post -->
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6">
                <h2 class="font-mono text-base font-bold tracking-wider text-cyan-400">PERBANDINGAN INDEKS KAB (PRE VS POST)</h2>
                <div class="mt-4 space-y-4">
                    @foreach (['knowledge' => 'Knowledge (Pengetahuan)', 'attitude' => 'Attitude (Sikap)', 'behavior' => 'Behavior (Perilaku)'] as $kunci => $judul)
                        @php
                            $pre = $ringkasan['pre_test'][$kunci];
                            $post = $ringkasan['post_test'][$kunci];
                        @endphp
                        <div class="rounded-xl border border-slate-800 bg-slate-950/80 p-4">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-200">{{ $judul }}</span>
                                <span class="font-mono text-slate-300">
                                    Pre: <strong class="text-slate-100">{{ number_format($pre, 1) }}</strong> → Post: <strong class="text-emerald-400">{{ number_format($post, 1) }}</strong>
                                </span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-800">
                                <div class="h-full rounded-full bg-cyan-400" style="width: {{ min(100, max(0, $post)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($ringkasan['knowing_doing_gap'] !== null)
                    <div class="mt-4 rounded-xl border border-amber-400/40 bg-amber-500/10 p-4 text-xs text-amber-200">
                        <span class="font-mono font-bold">KNOWING–DOING GAP: {{ number_format($ringkasan['knowing_doing_gap'], 1) }} POIN</span>
                        <p class="mt-1 text-slate-300">
                            Selisih antara klaim perilaku awal (Indeks Behavior Pre-Test: {{ number_format($ringkasan['pre_test']['behavior'], 1) }}) dengan tindakan aktual di Arena Simulasi ({{ number_format($ringkasan['rata_simulasi'] ?? 0, 1) }}).
                        </p>
                    </div>
                @endif
            </div>

            <!-- Rincian Riwayat 6 Skenario -->
            <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6">
                <h2 class="font-mono text-base font-bold tracking-wider text-cyan-400">REKAP KEPUTUSAN SIMULASI 2D</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($mahasiswa->riwayatSimulasi->sortBy(fn ($r) => $r->opsiSimulasi?->skenarioSimulasi?->urutan) as $riwayat)
                        @php
                            $opsi = $riwayat->opsiSimulasi;
                            $skenario = $opsi?->skenarioSimulasi;
                        @endphp
                        @if ($skenario && $opsi)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-800 bg-slate-950/80 px-4 py-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-cyan-400">{{ $skenario->kode_skenario }}</span>
                                        <span class="truncate text-xs font-medium text-slate-200">{{ $skenario->judul_skenario }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-400">Pilihan Opsi {{ $opsi->label_opsi }} &bull; {{ $riwayat->durasi_detik ?? 0 }} detik</p>
                                </div>
                                <span class="shrink-0 rounded-lg border px-2.5 py-1 font-mono text-xs font-bold {{ $opsi->adalah_benar ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300' }}">
                                    {{ $opsi->bobot_skor }} POIN
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@else
    <!-- FORMULIR PENGISIAN 10 BUTIR SUS -->
    <div class="mx-auto max-w-4xl">
        <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8">
            <span class="font-mono text-xs tracking-wider text-cyan-400">// TAHAP 5 — SYSTEM USABILITY SCALE (SUS)</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">EVALUASI KEGUNAAN SISTEM SECURLAB</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                Berikan penilaian pengalaman Anda selama menggunakan antarmuka, modul, dan simulasi SecurLab pada skala <strong class="text-slate-200">1 (Sangat Tidak Setuju)</strong> hingga <strong class="text-slate-200">5 (Sangat Setuju)</strong>.
            </p>
        </div>

        <form method="POST" action="{{ route('mahasiswa.evaluasi-sus.store') }}" class="mt-6 space-y-4">
            @csrf

            @foreach ($pernyataanSus as $nomor => $teks)
                @php
                    $namaKolom = "p{$nomor}";
                    $nilaiLama = (int) old($namaKolom, 0);
                @endphp
                <div class="rounded-2xl border border-cyan-500/25 bg-slate-900/90 p-5">
                    <div class="flex items-center justify-between">
                        <span class="rounded-md border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-0.5 font-mono text-xs font-bold text-cyan-400">
                            SUS-{{ str_pad((string) $nomor, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="font-mono text-[11px] text-slate-500">
                            {{ $nomor % 2 === 1 ? 'Pernyataan Positif' : 'Pernyataan Kontrol' }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm sm:text-base leading-relaxed text-slate-100">{{ $teks }}</p>

                    <div class="mt-4 grid grid-cols-5 gap-2 sm:gap-3">
                        @foreach ([1 => 'Sangat Tidak Setuju', 2 => 'Tidak Setuju', 3 => 'Netral', 4 => 'Setuju', 5 => 'Sangat Setuju'] as $skor => $ket)
                            <label class="flex flex-col items-center justify-center rounded-xl border p-2.5 text-center cursor-pointer transition hover:border-cyan-400/60 {{ $nilaiLama === $skor ? 'border-cyan-400 bg-cyan-500/15 text-cyan-300' : 'border-slate-800 bg-slate-950/80 text-slate-400' }}">
                                <input type="radio" name="{{ $namaKolom }}" value="{{ $skor }}" @checked($nilaiLama === $skor) required class="sr-only peer">
                                <span class="font-mono text-base font-bold peer-checked:text-cyan-300">{{ $skor }}</span>
                                <span class="mt-1 hidden text-[10px] sm:block peer-checked:text-cyan-200">{{ $ket }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="rounded-2xl border border-cyan-500/25 bg-slate-900/90 p-5">
                <label for="komentar_saran" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">
                    KOMENTAR ATAU SARAN PENGEMBANGAN (OPSIONAL)
                </label>
                <textarea id="komentar_saran" name="komentar_saran" rows="3"
                          placeholder="Tuliskan kesan atau masukan Anda mengenai tampilan maupun skenario simulasi SecurLab..."
                          class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">{{ old('komentar_saran') }}</textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="rounded-xl bg-cyan-500 px-6 py-3.5 font-mono text-xs font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition cursor-pointer">
                    SIMPAN EVALUASI SUS & LIHAT RAPOR AKHIR →
                </button>
            </div>
        </form>
    </div>
@endif
@endsection
