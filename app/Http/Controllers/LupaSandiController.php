<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\BrevoEmailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class LupaSandiController extends Controller
{
    private const MASA_BERLAKU_MENIT = 60;

    private const JEDA_KIRIM_ULANG_DETIK = 60;

    /**
     * Tampilkan formulir permintaan pemulihan kata sandi.
     */
    public function formPermintaan(): View
    {
        return view('auth.lupa-sandi');
    }

    /**
     * Validasi email, simpan token ter-hash, dan kirim tautan pemulihan melalui API Brevo.
     */
    public function kirimTautan(Request $request, BrevoEmailService $brevoService): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email', ''))),
        ]);

        $tervalidasi = $request->validate(
            [
                'email' => ['required', 'string', 'email', 'max:120'],
            ],
            [
                'email.required' => 'Alamat email terdaftar wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
            ]
        );

        $email = $tervalidasi['email'];
        $pengguna = User::query()->where('email', $email)->first();

        // Anti-enumerasi akun sesuai pedoman OWASP: pesan respons seragam baik terdaftar maupun tidak
        $pesanKonfirmasiNetral = 'Jika alamat email tersebut terdaftar di SecurLab, tautan pemulihan kata sandi telah dikirimkan ke kotak masuk (Inbox) atau folder Spam Anda (berlaku 60 menit).';

        if (! $pengguna) {
            return back()->with('status_email', $pesanKonfirmasiNetral);
        }

        $catatanLama = DB::table('password_reset_tokens')
            ->where('email', $pengguna->email)
            ->first();

        if ($catatanLama && $catatanLama->created_at) {
            $selisihDetik = Carbon::parse($catatanLama->created_at)->diffInSeconds(now());
            if ($selisihDetik < self::JEDA_KIRIM_ULANG_DETIK) {
                return back()
                    ->withInput()
                    ->with('peringatan', 'Tautan pemulihan baru saja dikirim. Silakan cek Inbox/Spam email Anda atau tunggu 1 menit sebelum meminta ulang.');
            }
        }

        $tokenMentah = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $pengguna->email],
            [
                'token' => Hash::make($tokenMentah),
                'created_at' => now(),
            ]
        );

        $tautanReset = route('sandi.reset.form', [
            'token' => $tokenMentah,
            'email' => $pengguna->email,
        ]);

        try {
            $brevoService->kirimEmailResetSandi($pengguna->email, $pengguna->nama, $tautanReset);
        } catch (Throwable $e) {
            DB::table('password_reset_tokens')->where('email', $pengguna->email)->delete();

            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Gagal mengirim email pemulihan: '.$e->getMessage(),
                ]);
        }

        return back()->with('status_email', $pesanKonfirmasiNetral);
    }

    /**
     * Tampilkan formulir pengaturan kata sandi baru dari tautan email.
     */
    public function formReset(Request $request, string $token): View
    {
        return view('auth.reset-sandi', [
            'token' => $token,
            'email' => strtolower((string) $request->query('email', '')),
        ]);
    }

    /**
     * Verifikasi token pemulihan 1x pakai dan perbarui kata sandi pengguna.
     */
    public function simpanSandiBaru(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email', ''))),
        ]);

        $tervalidasi = $request->validate(
            [
                'token' => ['required', 'string'],
                'email' => ['required', 'string', 'email', 'max:120'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'token.required' => 'Token pemulihan tidak valid.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]
        );

        $catatanToken = DB::table('password_reset_tokens')
            ->where('email', $tervalidasi['email'])
            ->first();

        if (! $catatanToken || ! $catatanToken->created_at) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Tautan pemulihan kata sandi tidak ditemukan atau sudah pernah digunakan.',
                ]);
        }

        $waktuKedaluwarsa = Carbon::parse($catatanToken->created_at)->addMinutes(self::MASA_BERLAKU_MENIT);
        if ($waktuKedaluwarsa->isPast()) {
            DB::table('password_reset_tokens')->where('email', $tervalidasi['email'])->delete();

            return redirect()
                ->route('lupa-sandi.form')
                ->withErrors([
                    'email' => 'Tautan pemulihan sudah kedaluwarsa (lebih dari 60 menit). Silakan minta tautan baru.',
                ]);
        }

        if (! Hash::check($tervalidasi['token'], $catatanToken->token)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Token pemulihan kata sandi tidak sah atau tidak cocok.',
                ]);
        }

        $pengguna = User::query()->where('email', $tervalidasi['email'])->first();
        if (! $pengguna) {
            DB::table('password_reset_tokens')->where('email', $tervalidasi['email'])->delete();

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun pengguna tidak ditemukan.',
                ]);
        }

        $pengguna->update([
            'password' => Hash::make($tervalidasi['password']),
            'remember_token' => Str::random(60),
        ]);

        // Hapus token segera setelah dipakai (single-use token)
        DB::table('password_reset_tokens')->where('email', $pengguna->email)->delete();

        return redirect()
            ->route('masuk')
            ->with('berhasil', 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
    }
}
