@extends('layouts.publik', ['judulHalaman' => 'Masuk Akun'])

@section('konten')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="rounded-sm border border-white/10 bg-[#12141E] p-6 sm:p-8">
        <div class="mb-6 border-l-[3px] border-[#FCEE0A] pl-3">
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// AUTENTIKASI PENGGUNA</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-tight text-[#F3F4F6]">MASUK SECURLAB</h1>
            <p class="mt-1 text-sm text-[#9CA3B8]">Gunakan Email Aktif (Gmail / Email Kampus) yang terdaftar.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-4 py-3 text-sm text-[#F3F4F6]">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('masuk.proses') }}" data-submit-lock class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Email Aktif (Gmail / Email Kampus)
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama.anda@gmail.com"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Kata Sandi
                </label>
                <input id="password" type="password" name="password" required
                       placeholder="Masukkan kata sandi"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div class="flex items-center justify-between gap-3">
                <label class="inline-flex min-h-[44px] items-center gap-2.5 text-xs text-[#9CA3B8] cursor-pointer">
                    <input type="checkbox" name="ingat_saya" value="1" class="h-4 w-4 rounded-sm border-white/20 bg-[#090A0F] text-[#FCEE0A]">
                    <span>Ingat sesi saya</span>
                </label>

                <a href="{{ route('lupa-sandi.form') }}" class="inline-flex min-h-[44px] items-center font-mono text-xs font-semibold text-[#00F0FF] hover:underline">
                    Lupa kata sandi?
                </a>
            </div>

            <button type="submit" class="cp-btn-primary min-h-[44px] w-full rounded-sm bg-[#FCEE0A] px-5 py-3 font-mono text-sm font-bold uppercase tracking-wider text-[#090A0F] hover:bg-[#FFF34D] transition cursor-pointer">
                MASUK KE SISTEM →
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#9CA3B8]">
            Belum memiliki akun mahasiswa?
            <a href="{{ route('daftar') }}" class="font-semibold text-[#00F0FF] hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
