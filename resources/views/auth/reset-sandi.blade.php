@extends('layouts.publik', ['judulHalaman' => 'Atur Ulang Kata Sandi'])

@section('konten')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="rounded-sm border border-white/10 bg-[#12141E] p-6 sm:p-8">
        <div class="mb-6 border-l-[3px] border-[#FCEE0A] pl-3">
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// PEMBARUAN KREDENSIAL</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-tight text-[#F3F4F6]">ATUR ULANG SANDI</h1>
            <p class="mt-1 text-sm text-[#9CA3B8]">
                Buat kata sandi baru minimal 8 karakter (disarankan menggunakan frasa sandi sesuai standar NIST SP 800-63B).
            </p>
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

        <form method="POST" action="{{ route('sandi.reset.simpan') }}" data-submit-lock class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Email Akun
                </label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                       placeholder="nama.anda@gmail.com"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Kata Sandi Baru (Min. 8 Karakter)
                </label>
                <input id="password" type="password" name="password" required autofocus
                       placeholder="Masukkan kata sandi baru"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Konfirmasi Kata Sandi Baru
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       placeholder="Ulangi kata sandi baru"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>

            <button type="submit" class="cp-btn-primary min-h-[44px] w-full rounded-sm bg-[#FCEE0A] px-5 py-3 font-mono text-sm font-bold uppercase tracking-wider text-[#090A0F] hover:bg-[#FFF34D] transition cursor-pointer">
                SIMPAN KATA SANDI BARU →
            </button>
        </form>
    </div>
</div>
@endsection
