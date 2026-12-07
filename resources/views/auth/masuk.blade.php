@extends('layouts.publik', ['judulHalaman' => 'Masuk Akun'])

@section('konten')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-cyan-500/30 bg-slate-900/90 p-6 sm:p-8 shadow-xl shadow-cyan-500/10">
        <div class="mb-6">
            <span class="font-mono text-xs tracking-wider text-cyan-400">// AUTENTIKASI PENGGUNA</span>
            <h1 class="mt-1 font-mono text-2xl font-bold tracking-wider text-slate-100">MASUK SECURLAB</h1>
            <p class="mt-1 text-sm text-slate-400">Gunakan email institusi <code class="text-cyan-300">@radenfatah.ac.id</code> Anda.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('masuk.proses') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">EMAIL INSTITUSI</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama.nim@radenfatah.ac.id"
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block font-mono text-xs font-semibold tracking-wider text-slate-300">KATA SANDI</label>
                <input id="password" type="password" name="password" required
                       placeholder="Masukkan kata sandi"
                       class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                    <input type="checkbox" name="ingat_saya" value="1" class="rounded border-slate-700 bg-slate-950 text-cyan-500 focus:ring-cyan-500">
                    <span>Ingat sesi saya</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-xl bg-cyan-500 px-5 py-3 font-mono text-sm font-bold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition cursor-pointer">
                MASUK KE SISTEM →
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-400">
            Belum memiliki akun mahasiswa?
            <a href="{{ route('daftar') }}" class="font-semibold text-cyan-400 hover:text-cyan-300">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
