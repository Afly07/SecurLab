<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BrevoEmailService
{
    private const ENDPOINT_API = 'https://api.brevo.com/v3/smtp/email';

    /**
     * Kirim email tautan pemulihan kata sandi melalui HTTP REST API Brevo (HTTPS Port 443).
     */
    public function kirimEmailResetSandi(string $emailTujuan, string $namaPenerima, string $tautanReset): void
    {
        $apiKey = trim((string) config('services.brevo.key', ''));
        $emailPengirim = trim((string) config('services.brevo.sender_email', 'hwisnu98@gmail.com'));
        $namaPengirim = trim((string) config('services.brevo.sender_name', 'SecurLab'));

        if ($apiKey === '' || str_contains($apiKey, 'ISI_API_KEY_BREVO')) {
            if (app()->environment(['local', 'testing'])) {
                Log::info('[SecurLab Brevo Fallback] Tautan reset kata sandi dibuat (BREVO_API_KEY belum diisi).', [
                    'email' => $emailTujuan,
                    'tautan_reset' => $tautanReset,
                ]);

                return;
            }

            throw new RuntimeException('Konfigurasi BREVO_API_KEY pada server belum diisi.');
        }

        $namaAman = htmlspecialchars($namaPenerima, ENT_QUOTES, 'UTF-8');
        $tautanAman = htmlspecialchars($tautanReset, ENT_QUOTES, 'UTF-8');

        $htmlContent = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pemulihan Kata Sandi SecurLab</title>
</head>
<body style="margin:0;padding:24px;background-color:#090A0F;color:#F3F4F6;font-family:'Segoe UI',Arial,sans-serif;">
    <div style="max-width:560px;margin:0 auto;background-color:#12141E;border:1px solid #262A3B;border-top:4px solid #FCEE0A;padding:32px;">
        <p style="margin:0;font-family:monospace;font-size:11px;letter-spacing:1.5px;color:#00F0FF;text-transform:uppercase;">
            // SECURLAB — PROTOKOL PEMULIHAN AKUN
        </p>
        <h2 style="margin:8px 0 16px;font-size:22px;color:#F3F4F6;">
            Permintaan Atur Ulang Kata Sandi
        </h2>
        <p style="margin:0 0 16px;font-size:14px;line-height:1.6;color:#D1D5DB;">
            Halo <strong>{$namaAman}</strong>,
        </p>
        <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#D1D5DB;">
            Sistem SecurLab menerima permintaan untuk mengatur ulang kata sandi akun Anda. Silakan klik tombol di bawah ini untuk membuat kata sandi baru (berlaku selama <strong>60 menit</strong> dan hanya untuk <strong>1 kali pemakaian</strong>):
        </p>
        <div style="margin:24px 0;text-align:center;">
            <a href="{$tautanAman}" style="display:inline-block;background-color:#FCEE0A;color:#090A0F;font-weight:700;font-size:14px;text-decoration:none;padding:13px 26px;border-radius:3px;letter-spacing:0.5px;">
                ATUR ULANG KATA SANDI &rarr;
            </a>
        </div>
        <p style="margin:20px 0 8px;font-size:12px;line-height:1.6;color:#9CA3B8;">
            Jika tombol di atas tidak dapat diklik, salin dan tempel tautan resmi berikut ke peramban Anda:
        </p>
        <p style="margin:0 0 24px;padding:10px 12px;background-color:#090A0F;border:1px solid #262A3B;font-family:monospace;font-size:11px;word-break:break-all;color:#00F0FF;">
            {$tautanAman}
        </p>
        <hr style="border:none;border-top:1px solid #262A3B;margin:20px 0;">
        <p style="margin:0;font-size:12px;line-height:1.6;color:#9CA3B8;">
            <strong>Catatan Keamanan (Tabayyun Digital):</strong> Periksa selalu kesesuaian domain tautan sebelum memasukkan kata sandi baru. Jika Anda tidak merasa mengajukan permintaan ini, abaikan email ini—kata sandi akun Anda tetap aman.
        </p>
    </div>
</body>
</html>
HTML;

        $textContent = "Halo {$namaPenerima},\n\n"
            ."Kami menerima permintaan pemulihan kata sandi akun SecurLab Anda.\n"
            ."Gunakan tautan berikut untuk mengatur ulang kata sandi (berlaku 60 menit):\n"
            ."{$tautanReset}\n\n"
            .'Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan pesan ini.';

        $respons = Http::timeout(15)
            ->acceptJson()
            ->withHeaders([
                'api-key' => $apiKey,
            ])
            ->post(self::ENDPOINT_API, [
                'sender' => [
                    'name' => $namaPengirim,
                    'email' => $emailPengirim,
                ],
                'to' => [
                    [
                        'email' => $emailTujuan,
                        'name' => $namaPenerima,
                    ],
                ],
                'subject' => '[SecurLab] Tautan Pemulihan Kata Sandi Akun Anda',
                'htmlContent' => $htmlContent,
                'textContent' => $textContent,
            ]);

        if (! $respons->successful()) {
            Log::error('[SecurLab Brevo Error] Gagal mengirim email reset kata sandi.', [
                'status' => $respons->status(),
                'body' => $respons->body(),
            ]);

            throw new RuntimeException('Layanan pengiriman email Brevo menolak permintaan (HTTP '.$respons->status().'). Pastikan BREVO_API_KEY dan email pengirim sudah terverifikasi di Brevo.');
        }
    }
}
