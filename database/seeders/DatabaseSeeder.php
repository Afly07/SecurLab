<?php

namespace Database\Seeders;

use App\Models\KategoriAncaman;
use App\Models\ModulEdukasi;
use App\Models\OpsiSimulasi;
use App\Models\PertanyaanKab;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data awal Sistem Informasi SecurLab sesuai spesifikasi PRD.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@radenfatah.ac.id'],
            [
                'nama' => 'Administrator SecurLab',
                'password' => Hash::make('password123'),
                'peran' => 'admin',
                'nim' => null,
                'angkatan' => null,
                'jenis_kelamin' => null,
                'persetujuan_etik' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'rafly.24021450028@radenfatah.ac.id'],
            [
                'nama' => 'Rafly Ahmad',
                'password' => Hash::make('password123'),
                'peran' => 'mahasiswa',
                'nim' => '24021450028',
                'angkatan' => 2024,
                'jenis_kelamin' => 'L',
                'persetujuan_etik' => now(),
            ]
        );

        $sandi = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'SANDI'],
            [
                'nama_kategori' => 'Manajemen Kata Sandi & 2FA',
                'deskripsi' => 'Praktik pembuatan kata sandi kuat yang unik di setiap akun akademik/pribadi serta perlindungan berlapis dengan Autentikasi Dua Faktor (2FA).',
                'urutan' => 1,
            ]
        );

        $phishing = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'PHISHING'],
            [
                'nama_kategori' => 'Deteksi Phishing & Rekayasa Sosial',
                'deskripsi' => 'Identifikasi pesan penipuan berkedok akademik/beasiswa, berkas berbahaya (.apk), serta situs tiruan pencuri kredensial SIAKAD.',
                'urutan' => 2,
            ]
        );

        $privasi = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'PRIVASI'],
            [
                'nama_kategori' => 'Perlindungan Privasi Data & Media Sosial',
                'deskripsi' => 'Pengendalian jejak digital pribadi, keamanan identitas mahasiswa (KTM/NIM), lokasi waktu nyata, dan pembatasan izin aplikasi di perangkat.',
                'urutan' => 3,
            ]
        );

        $daftarModul = [
            [
                'kategori_ancaman_id' => $sandi->id,
                'judul_modul' => 'Arsitektur Kata Sandi Kuat & Benteng 2FA Akademik',
                'slug' => 'arsitektur-kata-sandi-kuat-dan-benteng-2fa',
                'ringkasan' => 'Pelajari mengapa kombinasi tanggal lahir atau NIM sangat mudah ditebak, bahaya daur ulang sandi lintas layanan, dan cara kerja Autentikasi Dua Faktor (2FA).',
                'estimasi_menit' => 4,
                'urutan' => 1,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Mengapa Kata Sandi Mahasiswa Sering Dibobol?
Banyak mahasiswa menggunakan pola kata sandi yang mudah ditebak seperti kombinasi **nama panggilan + NIM** atau **tanggal lahir** serta memakainya berulang kali untuk SIAKAD, email kampus (`@radenfatah.ac.id`), dan media sosial.

Ketika satu platform pihak ketiga mengalami kebocoran data (*data breach*), penyerang menjalankan serangan **Credential Stuffing**—mencoba pasangan email dan sandi bocor tersebut secara otomatis ke portal akademik dan akun penting lainnya.

### Prinsip Kata Sandi Tangguh (Passphrase)
1. **Panjang minimal 12 karakter:** Gunakan rangkaian 3–4 kata acak (*passphrase*) yang mudah diingat namun sulit ditebak mesin, contoh: `KopiPagi!KampusPalembang42`.
2. **Satu Akun, Satu Kata Sandi Unik:** Jangan pernah menyamakan kata sandi SIAKAD/email institusi dengan akun game, e-commerce, atau situs tidak resmi.
3. **Gunakan Password Manager:** Simpan kredensial secara terenkripsi alih-alih mencatatnya di catatan ponsel tanpa kunci.

### Peran Kritis Autentikasi Dua Faktor (2FA) & Kode OTP
- **2FA berbasis Aplikasi Authenticator (TOTP)** lebih tahan penyadapan dibandingkan SMS biasa.
- **Kode OTP bersifat rahasia mutlak:** Pihak kampus, dosen, admin IT, maupun bank **tidak pernah** meminta kode OTP melalui chat atau telepon. Memberikan OTP sama dengan menyerahkan kunci cadangan akun Anda.
MATERI,
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'judul_modul' => 'Membongkar Phishing Kampus, File .APK & Domain Palsu',
                'slug' => 'membongkar-phishing-kampus-apk-dan-domain-palsu',
                'ringkasan' => 'Kenali ciri manipulasi psikologis (urgensi palsu), jebakan lampiran .apk di WhatsApp, dan mitos ikon gembok HTTPS pada halaman login SIAKAD tiruan.',
                'estimasi_menit' => 5,
                'urutan' => 2,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Anatomi Serangan Rekayasa Sosial di Lingkungan Kampus
Pelaku *phishing* tidak meretas server secara langsung, melainkan memanipulasi emosi korban melalui:
- **Rasa Mendesak (*Urgency*):** *"Akun SIAKAD Anda akan diblokir dalam 2 jam jika tidak verifikasi ulang!"*
- **Iming-iming Hadiah/Beasiswa:** *"Selamat! Anda lolos pencairan bantuan UKT, unduh formulir terlampir."*
- **Pencatutan Otoritas:** Mengatasnamakan Bagian Kemahasiswaan, Akademik, atau Pimpinan Fakultas dari nomor pribadi tidak resmi.

### Bahaya Berkas `.APK` di Pesan Instan
Dokumen resmi pengumuman kampus selalu didistribusikan dalam format dokumen standar (seperti `.pdf`) atau melalui portal resmi kampus. Berkas berekstensi **`.apk`** (misalnya `Pengumuman_Beasiswa_2026.apk` atau `Undangan_Wisuda.apk`) adalah **paket instalasi aplikasi Android** yang dapat menyadap SMS OTP, notifikasi perbankan, dan kontak korban.

### Mitos Ikon Gembok HTTPS pada Halaman Login Palsu
- Ikon gembok **`https://`** hanya menandakan jalur komunikasi terenkripsi antara browser dan server tujuan—**bukan jaminan situs tersebut resmi!**
- Penipu dapat membuat sertifikat HTTPS gratis dalam hitungan menit pada domain tiruan seperti `siakad-radenfatah.xyz` atau `radenfatah-login.com`.
- Selalu periksa **domain utama** sebelum mengetikkan NIM dan kata sandi: pastikan berada pada domain resmi institusi (`*.radenfatah.ac.id`).
MATERI,
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'judul_modul' => 'Higiene Privasi Digital, Oversharing KTM & Izin Aplikasi',
                'slug' => 'higiene-privasi-digital-oversharing-dan-izin-aplikasi',
                'ringkasan' => 'Cara melindungi data identitas pribadi (PII) di media sosial, bahaya berbagi lokasi real-time, dan prinsip hak akses minimum pada aplikasi ponsel.',
                'estimasi_menit' => 4,
                'urutan' => 3,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Risiko Oversharing Identitas Mahasiswa di Media Sosial
Mengunggah foto **Kartu Tanda Mahasiswa (KTM)**, KTP, Kartu Rencana Studi (KRS), atau *boarding pass* secara publik membuka celah pencurian identitas (*identity theft*) dan *doxing*. Kombinasi nama lengkap, NIM, foto wajah, kode batang, dan tanggal lahir sering dipakai pelaku untuk:
- Mengajukan reset akun atau rekayasa sosial ke layanan administrasi.
- Menyalahgunakan identitas pada layanan keuangan digital.

### Jejak Lokasi Waktu Nyata (*Real-Time Geotagging*)
Membagikan lokasi kos atau tempat keberadaan secara *real-time* di cerita publik memudahkan pihak asing memetakan rutinitas harian Anda. Jika ingin mengunggah momen kegiatan, lakukan *posting* setelah meninggalkan lokasi (*delayed posting*) atau batasi audiens ke teman dekat.

### Prinsip *Least Privilege* pada Izin Aplikasi (*App Permissions*)
Sebelum menekan tombol **Izinkan (*Allow*)** saat memasang aplikasi baru, tanyakan relevansi fungsinya:
- Aplikasi kalkulator atau pengedit filter foto **tidak membutuhkan** izin akses **Daftar Kontak, Log Panggilan, dan Baca SMS**.
- Cabut izin berlebihan di pengaturan privasi ponsel dan hanya unduh aplikasi dari toko aplikasi resmi dengan meninjau reputasi pengembangnya.
MATERI,
            ],
        ];

        foreach ($daftarModul as $dataModul) {
            ModulEdukasi::query()->updateOrCreate(
                ['slug' => $dataModul['slug']],
                $dataModul
            );
        }

        $daftarSkenario = [
            [
                'kategori_ancaman_id' => $sandi->id,
                'kode_skenario' => 'SIM-01',
                'judul_skenario' => 'Evaluasi Kekuatan & Pemakaian Ulang Kata Sandi SIAKAD',
                'tipe_tampilan' => 'uji_sandi',
                'pengirim_tiruan' => 'Portal Keamanan Akun Akademik',
                'url_tiruan' => 'https://akun.radenfatah.ac.id/pengaturan-sandi',
                'narasi_kasus' => 'Anda diminta memperbarui kata sandi portal akademik SIAKAD. Saat ini Anda terbiasa memakai kata sandi "rafly2005" yang juga dipakai pada akun media sosial dan toko daring agar tidak mudah lupa. Manakah keputusan pengelolaan kata sandi yang paling aman?',
                'catatan_indikator' => 'Indikator kunci: (1) Kata sandi pendek berbasis nama + tahun lahir sangat rentan terhadap brute-force/dictionary attack; (2) Pemakaian ulang kata sandi (password reuse) lintas layanan berisiko terkena credential stuffing jika salah satu situs bocor; (3) Passphrase unik >= 12 karakter dengan kombinasi huruf besar, kecil, angka, dan simbol adalah standar aman.',
                'urutan' => 1,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Tetap memakai variasi "Rafly2005!" untuk SIAKAD dan seluruh akun media sosial supaya seragam dan mudah diingat.',
                        'adalah_benar' => false,
                        'bobot_skor' => 15,
                        'penjelasan_umpan_balik' => 'Kurang tepat. Walaupun ada huruf kapital dan tanda seru, memakai satu sandi yang sama di banyak layanan membuat akun SIAKAD ikut terancam bila akun pihak ketiga mengalami kebocoran data.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Mengganti sandi menjadi NIM lengkap "24021450028" khusus untuk SIAKAD saja.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! NIM adalah informasi publik yang diketahui teman sekelas dan tercantum di daftar hadir, sehingga sangat mudah ditebak dalam hitungan detik.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Membuat passphrase unik khusus SIAKAD minimal 12 karakter (misal: "SungaiMusi#Senja94Kampus") dan menyimpannya di Password Manager.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Tepat sekali! Passphrase panjang yang unik untuk SIAKAD menghentikan risiko credential stuffing sekaligus tahan terhadap serangan tebakan otomatis.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Membuat sandi acak lalu menuliskannya di bio profil akun kedua atau mengirimkannya ke grup chat agar mudah dicari.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Tidak aman. Menyimpan kata sandi dalam teks terbuka di ruang obrolan atau profil daring membuka celah akses tidak sah.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $sandi->id,
                'kode_skenario' => 'SIM-02',
                'judul_skenario' => 'Pengaturan 2FA & Permintaan Kode OTP Mendadak',
                'tipe_tampilan' => 'uji_sandi',
                'pengirim_tiruan' => 'Helpdesk TI Kampus (Telepon / Chat Masuk)',
                'url_tiruan' => 'https://sso.radenfatah.ac.id/keamanan-2fa',
                'narasi_kasus' => 'Tiba-tiba ponsel Anda menerima kode OTP 6 digit untuk masuk ke email institusi @radenfatah.ac.id. Satu menit kemudian, seseorang mengaku staf Helpdesk TI menghubungi Anda dan meminta kode 6 digit tersebut dengan alasan "sinkronisasi pemeliharaan server SIAKAD". Apa tindakan Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Munculnya kode OTP tanpa aktivitas login Anda menandakan kata sandi utama kemungkinan sudah diketahui pihak lain; (2) Staf TI resmi tidak pernah meminta kode OTP pengguna; (3) Tindakan tepat adalah menolak permintaan, segera mengganti kata sandi, dan mengaktifkan 2FA berbasis aplikasi Authenticator.',
                'urutan' => 2,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Segera menyebutkan kode OTP 6 digit tersebut agar proses sinkronisasi akun kampus tidak terkendala.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sangat berisiko! Memberikan kode OTP berarti mengizinkan penyerang mengambil alih akun email institusi Anda secara penuh.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menolak memberikan kode OTP, menutup komunikasi, segera mengganti kata sandi email kampus, dan memastikan 2FA Authenticator aktif.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Keputusan sangat tepat! OTP yang masuk tiba-tiba merupakan sinyal bahwa sandi Anda sedang dicoba pihak lain. Menolak memberikan OTP dan mengganti sandi langsung memutus serangan.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mematikan fitur 2FA di pengaturan akun supaya tidak terganggu notifikasi OTP lagi.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Salah langkah. Mematikan 2FA justru menghilangkan lapisan pelindung terakhir yang baru saja menyelamatkan akun Anda.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengirimkan tangkapan layar SMS OTP untuk menanyakan apakah pesan tersebut benar dari sistem mereka.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Tangkapan layar tetap memperlihatkan angka kode OTP aktif yang langsung dapat dipakai pelaku untuk masuk.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'kode_skenario' => 'SIM-03',
                'judul_skenario' => 'Pesan WhatsApp Pengumuman Beasiswa Berlampir File .APK',
                'tipe_tampilan' => 'pesan_chat',
                'pengirim_tiruan' => '+62 813-9900-4412 (Admin Beasiswa Rektorat)',
                'url_tiruan' => 'Lampiran: Daftar_Penerima_Beasiswa_UINRF_2026.apk (4.8 MB)',
                'narasi_kasus' => 'Anda menerima pesan WhatsApp dari nomor tidak dikenal berfoto logo kampus: "Selamat! NIM Anda terdaftar sebagai kandidat pencairan Beasiswa Prestasi Semester Genap. Batas konfirmasi pukul 15.00 WIB hari ini. Silakan buka daftar nama & cetak bukti melalui file Daftar_Penerima_Beasiswa_UINRF_2026.apk terlampir." Bagaimana respons Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Nomor pribadi tidak dikenal mencatut instansi kampus; (2) Tekanan waktu mendesak (batas pukul 15.00 WIB); (3) Ekstensi berkas .apk adalah installer aplikasi berbahaya (malware pencuri SMS/OTP), bukan dokumen pengumuman resmi (.pdf).',
                'urutan' => 3,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Mengunduh dan menginstal file .apk tersebut karena takut kehilangan kuota beasiswa sebelum pukul 15.00 WIB.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Menginstal berkas .apk dari pesan instan dapat menanamkan trojan penyadap SMS OTP dan menguras akun keuangan di ponsel Anda.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Meneruskan pesan beserta file .apk ke grup WhatsApp angkatan agar teman-teman lain ikut mengecek namanya.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Kurang bijak. Meneruskan file .apk mentah ke grup justru berpotensi membuat rekan mahasiswa lain menjadi korban malware.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Tidak mengunduh file .apk, memverifikasi informasi beasiswa melalui situs/kanal resmi kampus, serta memblokir & melaporkan nomor pengirim.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Tepat sekali! Anda mengenali ekstensi berbahaya .apk dan taktik urgensi palsu, serta memverifikasi informasi hanya dari kanal resmi institusi.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Membalas pesan dengan mengirimkan foto KTM, buku tabungan, dan nomor HP aktif untuk konfirmasi manual.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Berisiko tinggi. Mengirimkan data pribadi dan perbankan ke nomor penipu membuka peluang penipuan lanjutan dan pencurian identitas.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'kode_skenario' => 'SIM-04',
                'judul_skenario' => 'Halaman Login SIAKAD Palsu Ber-HTTPS di Domain Tiruan',
                'tipe_tampilan' => 'halaman_login',
                'pengirim_tiruan' => 'Notifikasi Email: Verifikasi KRS Mahasiswa',
                'url_tiruan' => 'https://siakad-radenfatah.xyz/auth/login-mahasiswa',
                'narasi_kasus' => 'Anda mengeklik tautan dari email bertajuk "Sinkronisasi KRS Wajib" dan diarahkan ke halaman login berdesain identik dengan SIAKAD UIN Raden Fatah. Pada bilah alamat browser terlihat ikon gembok aman dan alamat "https://siakad-radenfatah.xyz/auth/login-mahasiswa" yang meminta NIM serta kata sandi SIAKAD. Apa yang Anda lakukan?',
                'catatan_indikator' => 'Indikator kunci: (1) Domain "siakad-radenfatah.xyz" adalah domain tiruan (look-alike domain), bukan domain resmi akademik (*.radenfatah.ac.id); (2) Ikon gembok HTTPS hanya mengenkripsi koneksi ke server penyerang dan tidak menjamin keaslian pemilik situs.',
                'urutan' => 4,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Langsung memasukkan NIM dan kata sandi SIAKAD karena sudah ada ikon gembok HTTPS dan tampilannya persis sama.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Keliru! Sertifikat HTTPS gratis sangat mudah dipasang oleh pelaku phishing. Begitu Anda menekan Masuk, NIM dan sandi langsung terekam di server penipu.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menutup tab situs tiruan tersebut, tidak mengetikkan kredensial apa pun, lalu mengakses SIAKAD dengan mengetik alamat resmi berakhiran .radenfatah.ac.id secara mandiri.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Luar biasa! Anda jeli memeriksa nama domain utama (.xyz vs .radenfatah.ac.id) dan tidak terkecoh oleh tampilan visual maupun ikon gembok HTTPS.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mencoba login menggunakan akun email utama Google terlebih dahulu pada halaman tersebut.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sama berbahayanya! Memasukkan kredensial akun utama di halaman phishing justru menyerahkan akses email pribadi Anda ke pelaku.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Memasukkan NIM asli dan kata sandi lama untuk mengetes apakah situs tersebut benar-benar terhubung ke kampus.',
                        'adalah_benar' => false,
                        'bobot_skor' => 20,
                        'penjelasan_umpan_balik' => 'Kurang aman. Situs phishing biasanya tetap menerima input apa pun, dan kata sandi lama masih mengungkapkan pola pembuatan kata sandi Anda.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'kode_skenario' => 'SIM-05',
                'judul_skenario' => 'Unggahan Foto KTM & Lokasi Real-Time di Media Sosial Publik',
                'tipe_tampilan' => 'privasi_akun',
                'pengirim_tiruan' => 'Antarmuka Unggah Cerita Media Sosial (@mahasiswa_uinrf)',
                'url_tiruan' => 'https://sosmed.id/unggah-cerita-publik',
                'narasi_kasus' => 'Untuk merayakan kelulusan seleksi kepanitiaan kampus, Anda hendak mengunggah foto Kartu Tanda Mahasiswa (KTM) yang menampilkan nama lengkap, NIM, barcode, serta menandai titik lokasi alamat tempat kos secara real-time pada akun media sosial berstatus Publik. Langkah mana yang paling menjaga privasi digital Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Foto KTM memuat PII (Personally Identifiable Information) dan kode identifikasi yang rawan disalahgunakan untuk pencurian identitas; (2) Geotagging lokasi kos secara real-time di akun publik membahayakan keamanan fisik pribadi.',
                'urutan' => 5,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Mengunggah foto KTM utuh beserta tag lokasi kos secara publik agar terlihat autentik oleh semua pengikut.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sangat berisiko! Data lengkap pada KTM dan lokasi tempat tinggal di akun publik mudah dipanen untuk doxing maupun penyalahgunaan identitas.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menutup hanya foto wajah pada KTM dengan stiker tetapi membiarkan NIM, barcode, dan lokasi real-time tetap terlihat publik.',
                        'adalah_benar' => false,
                        'bobot_skor' => 20,
                        'penjelasan_umpan_balik' => 'Belum aman. Barcode, NIM, nama lengkap, serta titik lokasi tempat tinggal tetap dapat dieksploitasi oleh pihak tidak bertanggung jawab.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Tidak mengunggah foto dokumen identitas (KTM/KTP), menonaktifkan tag lokasi real-time tempat tinggal, dan membatasi visibilitas unggahan.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Sangat tepat! Anda menerapkan prinsip minimisasi data pribadi di ruang publik dan melindungi keamanan lokasi tempat tinggal Anda.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Tetap mengunggahnya secara publik sekarang lalu berencana menghapusnya besok pagi.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Tidak efektif. Jejak digital di akun publik dapat ditangkap layar (screenshot) atau diindeks bot hanya dalam hitungan detik setelah diunggah.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'kode_skenario' => 'SIM-06',
                'judul_skenario' => 'Peninjauan Izin Akses Berlebihan pada Aplikasi Edit Foto',
                'tipe_tampilan' => 'privasi_akun',
                'pengirim_tiruan' => 'Dialog Izin Sistem Android — "GlowFilter Cam Pro"',
                'url_tiruan' => 'permission://android.os/glowfilter-cam-pro',
                'narasi_kasus' => 'Anda memasang aplikasi edit foto profil bernama "GlowFilter Cam Pro". Saat pertama kali dibuka, aplikasi memunculkan jendela wajib yang meminta izin akses penuh ke: (1) Galeri Foto, (2) Daftar Kontak Telepon, (3) Baca & Kirim SMS, serta (4) Lokasi Presisi di Latar Belakang. Apa keputusan paling tepat?',
                'catatan_indikator' => 'Indikator kunci: (1) Prinsip Least Privilege — aplikasi edit foto hanya memerlukan akses media/foto terpilih, bukan SMS, Kontak, atau Lokasi latar belakang; (2) Permintaan izin Baca SMS dan Kontak merupakan indikator kuat aplikasi pemanen data (spyware/fleeceware).',
                'urutan' => 6,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Menekan "Izinkan Semua" agar fitur filter foto segera terbuka tanpa hambatan.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Memberi izin Baca SMS dan Kontak pada aplikasi edit foto memungkinkan aplikasi memanen daftar kontak teman Anda dan membaca SMS OTP.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menolak izin yang tidak relevan (SMS, Kontak, Lokasi), dan mencopot pemasangan aplikasi jika tetap memaksa meminta akses sensitif tersebut.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Keputusan cerdas! Anda menerapkan prinsip hak akses minimum (least privilege) dan menghindari aplikasi yang meminta izin tidak wajar.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mengizinkan akses Kontak dan SMS sementara waktu, lalu berharap aplikasi tidak menyalahgunakannya.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Kurang tepat. Begitu izin diberikan, seluruh buku kontak dan riwayat pesan SMS dapat langsung diunggah ke server pihak ketiga dalam hitungan detik.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengizinkan Lokasi Presisi dan Kontak, asalkan menolak izin Baca SMS saja.',
                        'adalah_benar' => false,
                        'bobot_skor' => 25,
                        'penjelasan_umpan_balik' => 'Masih berisiko. Daftar kontak dan pelacakan lokasi latar belakang sama sekali tidak relevan bagi fungsi pengeditan foto.',
                    ],
                ],
            ],
        ];

        foreach ($daftarSkenario as $item) {
            $daftarOpsi = $item['opsi'];
            unset($item['opsi']);

            $skenario = SkenarioSimulasi::query()->updateOrCreate(
                ['kode_skenario' => $item['kode_skenario']],
                array_merge($item, ['status_aktif' => true])
            );

            foreach ($daftarOpsi as $opsi) {
                OpsiSimulasi::query()->updateOrCreate(
                    [
                        'skenario_simulasi_id' => $skenario->id,
                        'label_opsi' => $opsi['label_opsi'],
                    ],
                    $opsi
                );
            }
        }

        $daftarPertanyaanKab = [
            // Dimensi Knowledge (K1 - K5)
            [
                'kode_butir' => 'K1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya memahami bahwa penggunaan kata sandi yang sama untuk akun akademik (SIAKAD) dan media sosial meningkatkan risiko pengambilalihan akun jika terjadi kebocoran data.',
                'urutan' => 1,
            ],
            [
                'kode_butir' => 'K2',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya mengetahui bahwa Autentikasi Dua Faktor (2FA) dan kode OTP berfungsi sebagai lapisan pengaman tambahan meskipun kata sandi utama diketahui pihak lain.',
                'urutan' => 2,
            ],
            [
                'kode_butir' => 'K3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya memahami bahwa keberadaan ikon gembok HTTPS pada bilah alamat browser tidak menjamin bahwa suatu halaman login merupakan situs resmi kampus.',
                'urutan' => 3,
            ],
            [
                'kode_butir' => 'K4',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya mengetahui bahwa berkas lampiran berekstensi .apk yang dikirim melalui pesan instan berpotensi memasang program berbahaya pencuri data dan SMS OTP.',
                'urutan' => 4,
            ],
            [
                'kode_butir' => 'K5',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya memahami risiko penyalahgunaan identitas apabila mengunggah dokumen pribadi seperti KTM/KTP serta izin akses aplikasi berlebihan di perangkat seluler.',
                'urutan' => 5,
            ],

            // Dimensi Attitude (A1 - A5; A5 memiliki kategori_ancaman_id = NULL sesuai PRD)
            [
                'kode_butir' => 'A1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Menurut saya, membuat kata sandi yang panjang dan unik untuk akun akademik merupakan hal penting meskipun membutuhkan usaha lebih dibanding sandi sederhana.',
                'urutan' => 6,
            ],
            [
                'kode_butir' => 'A2',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Saya merasa perlu bersikap waspada dan tidak terburu-buru mengeklik tautan atau lampiran pengumuman beasiswa yang dikirim dari nomor tidak resmi.',
                'urutan' => 7,
            ],
            [
                'kode_butir' => 'A3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Menurut saya, memeriksa keaslian nama domain situs sebelum mengetikkan NIM dan kata sandi adalah kebiasaan yang wajib diterapkan setiap mahasiswa.',
                'urutan' => 8,
            ],
            [
                'kode_butir' => 'A4',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Saya meyakini bahwa menjaga kerahasiaan data identitas pribadi dan lokasi waktu nyata di media sosial lebih penting daripada sekadar mengikuti tren unggahan publik.',
                'urutan' => 9,
            ],
            [
                'kode_butir' => 'A5',
                'kategori_ancaman_id' => null,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Menurut saya, keamanan informasi di lingkungan kampus bukan hanya tanggung jawab tim TI, melainkan tanggung jawab aktif setiap mahasiswa pengguna sistem.',
                'urutan' => 10,
            ],

            // Dimensi Behavior (B1 - B5)
            [
                'kode_butir' => 'B1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya menggunakan kata sandi yang berbeda untuk akun akademik kampus dibandingkan dengan akun media sosial atau layanan daring lainnya.',
                'urutan' => 11,
            ],
            [
                'kode_butir' => 'B2',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya mengaktifkan fitur Autentikasi Dua Faktor (2FA) pada akun email/penting dan tidak pernah membagikan kode OTP kepada siapa pun.',
                'urutan' => 12,
            ],
            [
                'kode_butir' => 'B3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya selalu memeriksa alamat domain lengkap situs web dan menolak mengunduh berkas mencurigakan (seperti .apk) yang diterima melalui pesan obrolan.',
                'urutan' => 13,
            ],
            [
                'kode_butir' => 'B4',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya mengatur privasi akun media sosial serta menghindari pengunggahan foto kartu identitas (KTM/KTP) maupun lokasi tempat tinggal secara waktu nyata.',
                'urutan' => 14,
            ],
            [
                'kode_butir' => 'B5',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya meninjau ulang daftar izin akses aplikasi (seperti akses kontak, SMS, dan lokasi) pada ponsel dan menolak izin yang tidak relevan dengan fungsi aplikasi.',
                'urutan' => 15,
            ],
        ];

        foreach ($daftarPertanyaanKab as $butir) {
            PertanyaanKab::query()->updateOrCreate(
                ['kode_butir' => $butir['kode_butir']],
                array_merge($butir, ['status_aktif' => true])
            );
        }
    }
}
