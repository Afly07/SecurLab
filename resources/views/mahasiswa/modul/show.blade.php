@extends('layouts.mahasiswa', ['judulHalaman' => $modul->judul_modul])

@section('konten')
@php
    $kodeKat = $modul->kategoriAncaman?->kode_kategori ?? 'UMUM';
    $petaMicroCheck = [
        'SANDI' => [
            'tanya' => "Anda memakai sandi 14 karakter untuk akun gim, lalu hanya mengganti angka akhirnya dari '1' ke '2' untuk akun SIMAK. Apakah praktik ini aman?",
            'jawab' => 'Tidak aman. Modifikasi minor dari sandi lama mudah diprediksi algoritma mutasi credential stuffing apabila basis data gim tersebut bocor (Ur et al., 2015; Hodhod et al., 2023).',
        ],
        'PHISHING' => [
            'tanya' => 'Dari 3 alamat berikut, mana yang benar-benar berada pada domain resmi kampus: (A) https://simak-radenfatah.xyz/login, (B) https://simak.radenfatah.ac.id, atau (C) https://elearning.radenfatah.web.app?',
            'jawab' => 'Opsi (B). Opsi (A) berdomain utama .xyz dan (C) berdomain hosting gratis .web.app meski keduanya memakai ikon gembok https:// (Yasin et al., 2026).',
        ],
        'PRIVASI' => [
            'tanya' => 'Sebuah aplikasi pembaca PDF gratis meminta izin (1) Penyimpanan berkas, (2) Daftar Kontak, dan (3) Baca SMS. Izin mana saja yang wajib Anda tolak?',
            'jawab' => 'Tolak (2) Daftar Kontak dan (3) Baca SMS karena tidak relevan dengan fungsi membaca PDF dan berisiko menyadap kode OTP serta data relasi Anda (Armas & Taherdoost, 2025).',
        ],
    ];
    $microCheck = $petaMicroCheck[$kodeKat] ?? [
        'tanya' => 'Mengapa verifikasi mandiri melalui saluran resmi (Helpdesk / Admin SIMAK / PUSTIPD) selalu lebih aman dibanding mengikuti tautan mendesak?',
        'jawab' => 'Karena pelaku rekayasa sosial memanfaatkan tekanan waktu (urgensi) agar korban mengabaikan pemeriksaan keaslian sumber.',
    ];
@endphp

<!-- Sticky Reading Progress Bar (2px #FCEE0A di puncak viewport) -->
<div class="fixed top-0 left-0 z-50 h-[2px] w-full bg-transparent pointer-events-none">
    <div id="cp-reading-progress" class="h-[2px] w-0 bg-[#FCEE0A] transition-all duration-75"></div>
</div>

<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('mahasiswa.modul.index') }}" class="inline-flex min-h-[44px] items-center font-mono text-xs text-[#00F0FF] hover:underline">
            ← KEMBALI KE KATALOG MODUL
        </a>
        <span class="font-mono text-xs tabular-nums text-[#00E599]">ESTIMASI BACA {{ $modul->estimasi_menit }} MENIT</span>
    </div>

    <div class="grid items-start gap-8 lg:grid-cols-12">
        <!-- Kolom Utama Bacaan Nyaman (max-w-[68ch] & line-height 1.75) -->
        <div class="lg:col-span-8 space-y-6">
            <article class="cp-panel rounded-sm p-6 sm:p-10">
                <div class="max-w-[68ch]">
                    <span class="inline-block rounded-sm border border-[#00F0FF]/40 bg-[#00F0FF]/10 px-2.5 py-0.5 font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                        {{ $kodeKat }} — {{ $modul->kategoriAncaman?->nama_kategori }}
                    </span>

                    <h1 class="mt-4 font-hud text-3xl sm:text-4xl font-bold tracking-tight text-[#F3F4F6] leading-tight">
                        {{ $modul->judul_modul }}
                    </h1>

                    <p class="mt-4 border-l-[3px] border-[#FCEE0A] pl-4 text-sm leading-relaxed text-[#9CA3B8]">
                        {{ $modul->ringkasan }}
                    </p>

                    <div id="cp-article-body"
                         class="cp-prose mt-8 space-y-5 text-[15.5px] leading-[1.75] text-[#F3F4F6] [&_h3]:mt-8 [&_h3]:font-hud [&_h3]:text-2xl [&_h3]:font-bold [&_h3]:tracking-tight [&_h3]:text-[#FCEE0A] [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2 [&_strong]:font-semibold [&_strong]:text-white [&_code]:rounded-sm [&_code]:bg-[#090A0F] [&_code]:border [&_code]:border-white/10 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-xs [&_code]:text-[#00F0FF]">
                        {!! $kontenHtml !!}
                    </div>
                </div>
            </article>

            <!-- Widget Micro-Check Interaktif -->
            <section data-micro-check class="cp-panel rounded-sm border-l-[3px] border-l-[#FCEE0A] p-6">
                <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#FCEE0A]">
                    // CEK PEMAHAMAN CEPAT (MICRO-CHECK)
                </span>
                <p class="mt-2 max-w-[68ch] text-sm sm:text-base font-medium leading-relaxed text-[#F3F4F6]">
                    {{ $microCheck['tanya'] }}
                </p>

                <button type="button" data-micro-reveal
                        class="mt-4 min-h-[44px] rounded-sm border border-[#00F0FF]/50 bg-[#00F0FF]/10 px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider text-[#00F0FF] hover:bg-[#00F0FF]/20 transition cursor-pointer">
                    TAMPILKAN JAWABAN &amp; ANALISIS RISET →
                </button>

                <div data-micro-answer class="mt-4 hidden rounded-sm border border-[#00E599]/40 bg-[#090A0F] p-4 max-w-[68ch]">
                    <p class="font-mono text-[11px] font-bold uppercase text-[#00E599]">PEMBAHASAN:</p>
                    <p class="mt-1 text-sm leading-relaxed text-[#F3F4F6]">{{ $microCheck['jawab'] }}</p>
                </div>
            </section>

            <!-- CTA Menuju Skenario Simulasi Terkait -->
            @if ($skenarioTerkait->isNotEmpty())
                <section class="cp-panel rounded-sm p-6">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <span class="font-mono text-[11px] uppercase tracking-wider text-[#00F0FF]">// UJI TINDAKAN AKTUAL</span>
                            <h2 class="mt-1 font-hud text-xl font-bold text-[#F3F4F6]">SKENARIO SANDBOX PILAR {{ $kodeKat }}</h2>
                        </div>
                        <a href="{{ route('mahasiswa.simulasi.show', $skenarioTerkait->first()->kode_skenario) }}"
                           class="cp-btn-primary inline-flex min-h-[44px] items-center justify-center px-5 py-2.5 text-xs">
                            UJI DI {{ $skenarioTerkait->first()->kode_skenario }} →
                        </a>
                    </div>

                    <div class="mt-4 divide-y divide-white/10 border-t border-white/10">
                        @foreach ($skenarioTerkait as $skenario)
                            <a href="{{ route('mahasiswa.simulasi.show', $skenario->kode_skenario) }}"
                               class="flex min-h-[48px] items-center justify-between py-3 hover:text-[#00F0FF] transition">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-xs font-bold text-[#00F0FF]">{{ $skenario->kode_skenario }}</span>
                                    <span class="text-sm text-[#F3F4F6]">{{ $skenario->judul_skenario }}</span>
                                </div>
                                <span class="font-mono text-xs text-[#9CA3B8]">BUKA →</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <!-- Kolom Kanan Desktop: Sticky Auto-TOC dengan Scroll-Spy -->
        <aside class="hidden lg:block lg:col-span-4 sticky top-24">
            <div class="cp-panel rounded-sm p-5">
                <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#00F0FF]">
                    // DAFTAR ISI OTOMATIS
                </p>
                <nav id="cp-auto-toc" class="mt-3 space-y-1">
                    <p class="text-xs text-[#9CA3B8]">Memuat struktur sub-bab...</p>
                </nav>
            </div>
        </aside>
    </div>
</div>
@endsection
