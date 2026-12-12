<?php

namespace App\Http\Controllers;

use App\Models\KategoriAncaman;
use App\Models\ModulEdukasi;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AutentikasiController extends Controller
{
    /**
     * Tampilkan halaman utama (landing page) SecurLab.
     */
    public function beranda(): View
    {
        $daftarKategori = KategoriAncaman::query()
            ->orderBy('urutan')
            ->get();

        $jumlahModul = ModulEdukasi::query()->where('status_aktif', true)->count();
        $jumlahSkenario = SkenarioSimulasi::query()->where('status_aktif', true)->count();

        return view('publik.beranda', compact('daftarKategori', 'jumlahModul', 'jumlahSkenario'));
    }

    /**
     * Tampilkan formulir pendaftaran mahasiswa.
     */
    public function formDaftar(): View
    {
        return view('auth.daftar');
    }

    /**
     * Proses pendaftaran akun mahasiswa baru sesuai validasi PRD v2.0 (FR-01).
     */
    public function daftar(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:120', 'unique:users,email'],
                'nim' => ['required', 'string', 'regex:/^\d{9,12}$/', 'unique:users,nim'],
                'angkatan' => ['required', 'integer', 'min:2018', 'max:2030'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'persetujuan_etik' => ['accepted'],
                'pernah_prasurvei' => ['nullable', 'boolean'],
                'sudah_mk_keamanan' => ['nullable', 'boolean'],
            ],
            [
                'nama.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Alamat email aktif wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.lowercase' => 'Alamat email harus menggunakan huruf kecil.',
                'email.unique' => 'Email ini sudah terdaftar di sistem.',
                'nim.required' => 'Nomor Induk Mahasiswa (NIM) wajib diisi.',
                'nim.regex' => 'NIM harus terdiri dari 9 sampai 12 digit angka tanpa spasi atau huruf.',
                'nim.unique' => 'NIM ini sudah terdaftar di sistem.',
                'angkatan.required' => 'Tahun angkatan wajib dipilih.',
                'angkatan.integer' => 'Tahun angkatan harus berupa angka tahun yang valid.',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'jenis_kelamin.in' => 'Pilihan jenis kelamin harus L atau P.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'persetujuan_etik.accepted' => 'Anda wajib menyetujui lembar persetujuan etik (informed consent) penelitian.',
            ]
        );

        $mahasiswa = User::query()->create([
            'nama' => $tervalidasi['nama'],
            'email' => $tervalidasi['email'],
            'password' => Hash::make($tervalidasi['password']),
            'peran' => 'mahasiswa',
            'nim' => $tervalidasi['nim'],
            'angkatan' => (int) $tervalidasi['angkatan'],
            'jenis_kelamin' => $tervalidasi['jenis_kelamin'],
            'persetujuan_etik' => now(),
            'pernah_prasurvei' => $request->boolean('pernah_prasurvei'),
            'sudah_mk_keamanan' => $request->boolean('sudah_mk_keamanan'),
        ]);

        Auth::login($mahasiswa);
        $request->session()->regenerate();

        return redirect()
            ->route('mahasiswa.dasbor')
            ->with('berhasil', 'Pendaftaran berhasil! Selamat datang di SecurLab. Silakan mulai dari Tahap 1 (Pre-Test KAB).');
    }

    /**
     * Tampilkan formulir masuk.
     */
    public function formMasuk(): View
    {
        return view('auth.masuk');
    }

    /**
     * Proses autentikasi pengguna dan arahkan sesuai peran.
     */
    public function masuk(Request $request): RedirectResponse
    {
        $kredensial = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        if (! Auth::attempt($kredensial, $request->boolean('ingat_saya'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Kombinasi email atau kata sandi tidak sesuai.',
                ]);
        }

        $request->session()->regenerate();

        $pengguna = $request->user();

        if ($pengguna && $pengguna->adalahAdmin()) {
            return redirect()->intended(route('admin.dasbor'));
        }

        return redirect()->intended(route('mahasiswa.dasbor'));
    }

    /**
     * Akhiri sesi pengguna yang sedang masuk.
     */
    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('masuk')
            ->with('berhasil', 'Anda telah keluar dari sesi SecurLab.');
    }
}
