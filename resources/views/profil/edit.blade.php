@php
    $layoutAktif = $pengguna->adalahAdmin() ? 'layouts.admin' : 'layouts.mahasiswa';
@endphp

@extends($layoutAktif, [
    'judulHalaman' => 'PROFIL SAYA & KEAMANAN SANDI',
    'subjudulHalaman' => 'Kelola informasi akun dan perbarui kata sandi akses SecurLab (UC-03)',
])

@section('konten')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="border-l-[3px] border-[#FCEE0A] bg-[#12141E] p-6 border border-white/10 rounded-sm">
        <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// UC-03 — IDENTITAS PENGGUNA</span>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#F3F4F6]">KELOLA PROFIL AKUN & KATA SANDI</h1>
        <p class="mt-1 text-sm text-[#9CA3B8]">
            Atribut identitas riset (<span class="font-mono text-[#F3F4F6]">NIM</span> &amp; <span class="font-mono text-[#F3F4F6]">Peran</span>) dikunci secara permanen (*read-only*) untuk menjaga integritas sampel penelitian.
        </p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Form 1: Informasi Profil -->
        <form method="POST" action="{{ route('profil.update') }}" data-submit-lock
              class="rounded-sm border border-white/10 bg-[#12141E] p-6 space-y-4">
            @csrf
            @method('PUT')

            <h2 class="font-mono text-sm font-bold uppercase tracking-wider text-[#00F0FF]">DATA PROFIL AKUN</h2>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <span class="block font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">Peran Sistem (Terkunci)</span>
                    <div class="mt-1 flex min-h-[44px] items-center rounded-sm border border-white/10 bg-[#090A0F]/70 px-3.5 font-mono text-xs uppercase text-[#9CA3B8]">
                        {{ $pengguna->peran }}
                    </div>
                </div>

                @if ($pengguna->adalahMahasiswa())
                    <div>
                        <span class="block font-mono text-[11px] uppercase tracking-wider text-[#9CA3B8]">NIM (Terkunci)</span>
                        <div class="mt-1 flex min-h-[44px] items-center rounded-sm border border-white/10 bg-[#090A0F]/70 px-3.5 font-mono text-xs tabular-nums text-[#9CA3B8]">
                            {{ $pengguna->nim }}
                        </div>
                    </div>
                @endif
            </div>

            <div>
                <label for="profil-nama" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Nama Lengkap</label>
                <input id="profil-nama" type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" required
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label for="profil-email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Email Aktif (Gmail / Email Kampus)</label>
                <input id="profil-email" type="email" name="email" value="{{ old('email', $pengguna->email) }}" required
                       placeholder="nama.anda@gmail.com"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>

            @if ($pengguna->adalahMahasiswa())
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="profil-angkatan" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Angkatan</label>
                        <select id="profil-angkatan" name="angkatan" required
                                class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                            @for ($tahun = (int) date('Y'); $tahun >= 2018; $tahun--)
                                <option value="{{ $tahun }}" @selected((int) old('angkatan', $pengguna->angkatan) === $tahun)>{{ $tahun }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label for="profil-jk" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Jenis Kelamin</label>
                        <select id="profil-jk" name="jenis_kelamin" required
                                class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                            <option value="L" @selected(old('jenis_kelamin', $pengguna->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                            <option value="P" @selected(old('jenis_kelamin', $pengguna->jenis_kelamin) === 'P')>Perempuan (P)</option>
                        </select>
                    </div>
                </div>

                <div class="rounded-sm border border-white/10 bg-[#090A0F] p-3.5 space-y-2">
                    <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#9CA3B8]">Variabel Kontrol Riset</p>
                    <label class="flex min-h-[40px] items-center gap-2.5 text-xs text-[#F3F4F6] cursor-pointer">
                        <input type="checkbox" name="pernah_prasurvei" value="1" @checked(old('pernah_prasurvei', $pengguna->pernah_prasurvei))
                               class="h-4 w-4 shrink-0 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                        <span>Pernah mengisi kuesioner pra-survei awal</span>
                    </label>
                    <label class="flex min-h-[40px] items-center gap-2.5 text-xs text-[#F3F4F6] cursor-pointer">
                        <input type="checkbox" name="sudah_mk_keamanan" value="1" @checked(old('sudah_mk_keamanan', $pengguna->sudah_mk_keamanan))
                               class="h-4 w-4 shrink-0 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                        <span>Sudah / sedang menempuh MK Keamanan Informasi</span>
                    </label>
                </div>
            @endif

            <div class="pt-2">
                <button type="submit" class="cp-btn-primary min-h-[44px] w-full rounded-sm bg-[#FCEE0A] px-5 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-[#090A0F] hover:bg-[#FFF34D] transition cursor-pointer">
                    SIMPAN PERUBAHAN PROFIL
                </button>
            </div>
        </form>

        <!-- Form 2: Ganti Kata Sandi -->
        <form method="POST" action="{{ route('profil.sandi') }}" data-submit-lock
              class="rounded-sm border border-white/10 bg-[#12141E] p-6 space-y-4">
            @csrf
            @method('PUT')

            <h2 class="font-mono text-sm font-bold uppercase tracking-wider text-[#00F0FF]">PERBARUI KATA SANDI</h2>

            <div>
                <label for="sandi_lama" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kata Sandi Saat Ini</label>
                <input id="sandi_lama" type="password" name="sandi_lama" required
                       placeholder="Masukkan kata sandi lama"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label for="sandi_baru" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Kata Sandi Baru (Min. 8 Karakter)</label>
                <input id="sandi_baru" type="password" name="sandi_baru" required
                       placeholder="Gunakan passphrase unik >= 12 karakter"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label for="sandi_baru_confirmation" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Konfirmasi Kata Sandi Baru</label>
                <input id="sandi_baru_confirmation" type="password" name="sandi_baru_confirmation" required
                       placeholder="Ulangi kata sandi baru"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div class="pt-2">
                <button type="submit" class="min-h-[44px] w-full rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-5 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-[#00F0FF] hover:bg-[#00F0FF]/20 transition cursor-pointer">
                    GANTI KATA SANDI AKUN
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
