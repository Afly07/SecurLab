@extends('layouts.publik', ['judulHalaman' => 'Lupa Kata Sandi'])

@section('konten')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="rounded-sm border border-white/10 bg-[#12141E] p-6 sm:p-8">
        <div class="mb-6 border-l-[3px] border-[#00F0FF] pl-3">
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// PEMULIHAN AKSES AKUN</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-tight text-[#F3F4F6]">LUPA KATA SANDI</h1>
            <p class="mt-1 text-sm text-[#9CA3B8]">
                Masukkan email aktif yang terdaftar untuk menerima tautan pengaturan ulang kata sandi di kotak masuk Anda.
            </p>
        </div>

        @if (session('status_email'))
            <div class="mb-5 rounded-sm border border-[#00E599]/50 bg-[#00E599]/10 px-4 py-3 text-sm text-[#F3F4F6]">
                <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00E599]">// TAUTAN TERKIRIM</p>
                <p class="mt-1 leading-relaxed">{{ session('status_email') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-sm border border-[#FF003C]/50 bg-[#FF003C]/10 px-4 py-3 text-sm text-[#F3F4F6]">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('lupa-sandi.kirim') }}" data-submit-lock class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-[#F3F4F6]">
                    Email Terdaftar (Gmail / Email Kampus)
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama.anda@gmail.com"
                       class="mt-1.5 min-h-[44px] w-full rounded-sm border border-white/15 bg-[#090A0F] px-4 py-2.5 text-sm text-[#F3F4F6] placeholder-[#9CA3B8]/60 focus:border-[#00F0FF] focus:outline-none">
            </div>

            <button type="submit" class="cp-btn-primary min-h-[44px] w-full rounded-sm bg-[#FCEE0A] px-5 py-3 font-mono text-sm font-bold uppercase tracking-wider text-[#090A0F] hover:bg-[#FFF34D] transition cursor-pointer">
                KIRIM TAUTAN PEMULIHAN →
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#9CA3B8]">
            Sudah ingat kata sandi Anda?
            <a href="{{ route('masuk') }}" class="font-semibold text-[#00F0FF] hover:underline">Kembali ke halaman Masuk</a>
        </p>
    </div>
</div>
@endsection
