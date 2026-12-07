@extends('layouts.publik', ['judulHalaman' => 'Daftar Mahasiswa'])

@section('konten')
<div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8 shadow-xl shadow-cyan-500/10">
        <div class="mb-6">
            <span class="font-mono text-xs tracking-wider text-cyan-400">// REGISTRASI PARTISIPAN</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">DAFTAR AKUN MAHASISWA</h1>
            <p class="mt-1 text-sm text-slate-400">Khusus sivitas mahasiswa aktif dengan email resmi <code class="text-cyan-300">@radenfatah.ac.id</code>.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                <p class="font-semibold">Pendaftaran belum berhasil:</p>
                <ul class="mt-1 list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('daftar.simpan') }}" class="space-y-5">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">NAMA LENGKAP</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                           placeholder="Contoh: Lulu Faza"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">EMAIL KAMPUS (@radenfatah.ac.id)</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama.nim@radenfatah.ac.id"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>

                <div>
                    <label for="nim" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">NIM</label>
                    <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required
                           placeholder="Contoh: 24021450006"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="angkatan" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">ANGKATAN</label>
                        <select id="angkatan" name="angkatan" required
                                class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                            <option value="">Pilih</option>
                            @for ($tahun = (int) date('Y'); $tahun >= 2020; $tahun--)
                                <option value="{{ $tahun }}" @selected((int) old('angkatan') === $tahun)>{{ $tahun }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">GENDER</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required
                                class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="password" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">KATA SANDI (MIN. 8 KARAKTER)</label>
                    <input id="password" type="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">KONFIRMASI KATA SANDI</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           placeholder="Ulangi kata sandi"
                           class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>
            </div>

            <!-- Informed Consent -->
            <div class="rounded-xl border border-cyan-500/30 bg-slate-950/90 p-4">
                <p class="font-mono text-xs font-bold tracking-wider text-cyan-400">PERSETUJUAN ETIK PENELITIAN (INFORMED CONSENT)</p>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-400">
                    Seluruh skenario di dalam SecurLab merupakan simulasi edukasi rekayasa yang aman. Data skor kuesioner KAB, riwayat simulasi, dan evaluasi SUS hanya digunakan untuk keperluan akademik secara rahasia dan dianonimkan (<code class="text-slate-300">R01..Rn</code>) pada laporan penelitian.
                </p>
                <label class="mt-3 flex items-start gap-2.5 text-xs text-slate-200 cursor-pointer">
                    <input type="checkbox" name="persetujuan_etik" value="1" @checked(old('persetujuan_etik')) required
                           class="mt-0.5 rounded border-slate-600 bg-slate-900 text-cyan-500 focus:ring-cyan-500">
                    <span>Saya memahami tujuan sistem ini dan secara sukarela menyetujui partisipasi sesuai ketentuan etik di atas.</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-xl bg-cyan-500 px-5 py-3 font-mono text-sm font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition cursor-pointer">
                BUAT AKUN & MULAI BELAJAR →
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-400">
            Sudah memiliki akun?
            <a href="{{ route('masuk') }}" class="font-semibold text-cyan-400 hover:text-cyan-300">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
