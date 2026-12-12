@extends('layouts.admin', [
    'judulHalaman' => $modeEdit ? 'UBAH AKUN MAHASISWA' : 'TAMBAH AKUN MAHASISWA',
])

@section('konten')
<div class="max-w-2xl">
    <form method="POST"
          action="{{ $modeEdit ? route('admin.mahasiswa.update', $mahasiswa) : route('admin.mahasiswa.store') }}"
          data-submit-lock
          class="rounded-sm border border-white/10 bg-[#12141E] p-6 space-y-5">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required
                   class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
        </div>

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Email Aktif (Gmail / Email Kampus)</label>
            <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" required
                   placeholder="nama.anda@gmail.com"
                   class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">NIM (9–12 Digit)</label>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required inputmode="numeric" pattern="\d{9,12}"
                       placeholder="24021450022"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Angkatan</label>
                <input type="number" name="angkatan" min="2018" max="2030" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
                    <option value="L" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'P')>Perempuan (P)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                Kata Sandi {{ $modeEdit ? '(Kosongkan Jika Tidak Diubah)' : '(Min. 8 Karakter)' }}
            </label>
            <input type="password" name="password" {{ $modeEdit ? '' : 'required' }}
                   class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-3.5 py-2.5 text-sm text-[#F3F4F6] focus:border-[#00F0FF] focus:outline-none">
        </div>

        <div class="rounded-sm border border-white/10 bg-[#090A0F] p-4 space-y-2">
            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">Variabel Kontrol Riset</p>
            <label class="flex min-h-[40px] items-center gap-2.5 text-xs text-[#F3F4F6] cursor-pointer">
                <input type="checkbox" name="pernah_prasurvei" value="1" @checked(old('pernah_prasurvei', $mahasiswa->pernah_prasurvei))
                       class="h-4 w-4 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                <span>Pernah mengisi pra-survei awal</span>
            </label>
            <label class="flex min-h-[40px] items-center gap-2.5 text-xs text-[#F3F4F6] cursor-pointer">
                <input type="checkbox" name="sudah_mk_keamanan" value="1" @checked(old('sudah_mk_keamanan', $mahasiswa->sudah_mk_keamanan))
                       class="h-4 w-4 rounded-sm border-white/25 bg-[#12141E] text-[#FCEE0A]">
                <span>Sudah menempuh MK Keamanan Informasi</span>
            </label>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.mahasiswa.index') }}" class="font-mono text-xs text-[#9CA3B8] hover:text-[#F3F4F6]">← BATAL</a>
            <button type="submit" class="cp-btn-primary min-h-[44px] rounded-sm bg-[#FCEE0A] px-6 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-[#090A0F] hover:bg-[#FFF34D] transition cursor-pointer">
                SIMPAN MAHASISWA
            </button>
        </div>
    </form>
</div>
@endsection
