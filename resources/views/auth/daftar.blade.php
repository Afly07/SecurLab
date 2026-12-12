@extends('layouts.publik', ['judulHalaman' => 'Daftar Mahasiswa'])

@section('konten')
<div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
    <div class="rounded-sm border border-white/10 bg-[#12141E] p-6 sm:p-8">
        <div class="mb-6 border-l-[3px] border-[#FCEE0A] pl-3">
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// REGISTRASI PARTISIPAN RISET</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-tight text-[#F3F4F6]">DAFTAR AKUN MAHASISWA</h1>
            <p class="mt-1 text-sm text-[#9CA3B8]">Daftarkan email aktif pribadi Anda (Gmail atau email kampus) beserta NIM 9–12 digit angka.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-4 py-3 text-sm text-[#F3F4F6]">
                <p class="font-semibold text-[#FF003C]">Pendaftaran belum berhasil:</p>
                <ul class="mt-1 list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('daftar.simpan') }}" data-submit-lock class="space-y-5">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Nama Lengkap</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                           placeholder="Contoh: M. Ilham Alfarizi"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Email Aktif (Gmail / Email Kampus)</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama.anda@gmail.com"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>

                <div>
                    <label for="nim" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">NIM (9–12 Digit Angka)</label>
                    <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required inputmode="numeric" pattern="\d{9,12}"
                           placeholder="Contoh: 24021450022"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="angkatan" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Angkatan</label>
                        <select id="angkatan" name="angkatan" required
                                class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                            <option value="">Pilih</option>
                            @for ($tahun = (int) date('Y'); $tahun >= 2020; $tahun--)
                                <option value="{{ $tahun }}" @selected((int) old('angkatan') === $tahun)>{{ $tahun }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Gender</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required
                                class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="password" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kata Sandi (Min. 8 Karakter)</label>
                    <input id="password" type="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           placeholder="Ulangi kata sandi"
                           class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
                </div>
            </div>

            <!-- Variabel Kontrol Riset (Opsional - Proposal FINAL-v5) -->
            <div class="rounded-sm border border-white/10 bg-[#090A0F] p-4 space-y-2.5">
                <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#FCEE0A]">DATA KONTROL RISET (OPSIONAL)</p>
                <label class="flex min-h-[44px] items-center gap-3 text-xs text-[#F3F4F6] cursor-pointer">
                    <input type="checkbox" name="pernah_prasurvei" value="1" @checked(old('pernah_prasurvei'))
                           class="h-4 w-4 shrink-0 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                    <span>Saya pernah mengisi kuesioner pra-survei awal penelitian keamanan informasi sebelumnya.</span>
                </label>
                <label class="flex min-h-[44px] items-center gap-3 text-xs text-[#F3F4F6] cursor-pointer">
                    <input type="checkbox" name="sudah_mk_keamanan" value="1" @checked(old('sudah_mk_keamanan'))
                           class="h-4 w-4 shrink-0 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                    <span>Saya sudah atau sedang menempuh mata kuliah Keamanan Informasi.</span>
                </label>
            </div>

            <!-- Informed Consent -->
            <div class="rounded-sm border border-white/10 border-l-[3px] border-l-[#00F0FF] bg-[#090A0F] p-4">
                <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">PERSETUJUAN ETIK PENELITIAN (INFORMED CONSENT)</p>
                <p class="mt-1.5 text-xs leading-relaxed text-[#9CA3B8]">
                    Seluruh skenario di dalam SecurLab merupakan simulasi edukasi rekayasa yang aman. Data skor kuesioner KAB, riwayat simulasi, dan evaluasi SUS hanya digunakan untuk keperluan akademik secara rahasia dan dianonimkan (<code class="font-mono text-[#F3F4F6]">R01..Rn</code>) pada laporan penelitian.
                </p>
                <label class="mt-3 flex min-h-[44px] items-center gap-3 text-xs text-[#F3F4F6] cursor-pointer">
                    <input type="checkbox" name="persetujuan_etik" value="1" @checked(old('persetujuan_etik')) required
                           class="h-4 w-4 shrink-0 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                    <span>Saya memahami tujuan sistem ini dan secara sukarela menyetujui partisipasi sesuai ketentuan etik di atas.</span>
                </label>
            </div>

            <button type="submit" class="cp-btn-primary min-h-[44px] w-full rounded-sm bg-[#FCEE0A] px-5 py-3 font-mono text-sm font-bold uppercase tracking-wider text-[#090A0F] hover:bg-[#FFF34D] transition cursor-pointer">
                BUAT AKUN & MULAI MISI →
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#9CA3B8]">
            Sudah memiliki akun?
            <a href="{{ route('masuk') }}" class="font-semibold text-[#00F0FF] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
