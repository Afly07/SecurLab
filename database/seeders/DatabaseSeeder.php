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
     * Isi data awal Sistem Informasi SecurLab v3.0 sesuai Proposal Penelitian FINAL-v5 & Korpus Riset 2022–2026.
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
                'pernah_prasurvei' => false,
                'sudah_mk_keamanan' => false,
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
                'pernah_prasurvei' => false,
                'sudah_mk_keamanan' => true,
            ]
        );

        $sandi = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'SANDI'],
            [
                'nama_kategori' => 'Manajemen Kata Sandi & MFA/2FA',
                'deskripsi' => 'Standar passphrase modern NIST SP 800-63B yang unik pada SIMAK, E-Learning, dan Silayar, penghindaran kata sandi bawaan/bocor, serta benteng Multi-Factor Authentication (MFA/2FA).',
                'urutan' => 1,
            ]
        );

        $phishing = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'PHISHING'],
            [
                'nama_kategori' => 'Deteksi Phishing & Rekayasa Sosial',
                'deskripsi' => 'Inspeksi anatomi URL tiruan portal SIMAK, deteksi manipulasi psikologis dan berkas berbahaya (.apk), serta protokol Tabayyun ke Helpdesk/PUSTIPD.',
                'urutan' => 2,
            ]
        );

        $privasi = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'PRIVASI'],
            [
                'nama_kategori' => 'Perlindungan Privasi Digital & Media Sosial',
                'deskripsi' => 'Pengendalian eksposur PII (KTM/NIM), mitigasi spear phishing akibat oversharing lokasi real-time, serta prinsip Least Privilege dan Amanah menjaga data pribadi.',
                'urutan' => 3,
            ]
        );

        $daftarModul = [
            [
                'kategori_ancaman_id' => $sandi->id,
                'judul_modul' => 'Arsitektur Kata Sandi Modern, Bahaya Daur Ulang, & Benteng 2FA',
                'slug' => 'arsitektur-kata-sandi-kuat-dan-benteng-2fa',
                'ringkasan' => 'Panduan autentikasi modern NIST SP 800-63B, risiko sandi bawaan SIMAK/Silayar, bahaya credential stuffing, serta nilai Amanah dalam menjaga akses akun.',
                'estimasi_menit' => 5,
                'urutan' => 1,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Ilusi Keamanan & Convenience over Security
Kata sandi merupakan gerbang autentikasi pertama pada sistem informasi akademik maupun akun pribadi, namun paling sering melemah akibat perilaku mengutamakan kenyamanan dibanding keamanan (*convenience over security*). Pengguna kerap mengira penambahan satu angka atau simbol di ujung kata sandi lama sudah kebal terhadap peretasan otomatis.

> **Fakta Riset (Alqahtani, 2022; Bang et al., 2012; Ur et al., 2015, 2016):** Pada survei terhadap 450 mahasiswa, **39%** menggunakan ulang kata sandi lama untuk akun baru, **30%** cenderung memakai satu sandi tunggal lintas layanan, dan **66%** menganggap sandi panjang unik di tiap akun merepotkan. Studi lain mencatat **80%** pengguna mempertahankan sandi lama bila memungkinkan (Bang et al., 2012), lebih dari **12%** menyisipkan tanggal lahir atau nomor ponsel, dan pengguna keliru mengira tambahan 1 angka atau tanda `!` di akhir sandi sudah memadai (Ur et al., 2015, 2016).

### Efek Domino Credential Stuffing & Risiko Sandi Bawaan Kampus
Ketika basis data layanan pihak ketiga mengalami kebocoran (*data breach*), penyerang menjalankan **Credential Stuffing**—menguji jutaan pasangan email dan sandi bocor tersebut secara otomatis ke portal lain. Memodifikasi hanya 1–2 karakter dari kata sandi lama tetap mudah diprediksi oleh algoritma mutasi kata sandi modern (Hodhod et al., 2023).

> **Kasus Kampus (SIMAK, E-Learning, & Silayar):** Kebiasaan mahasiswa yang tidak segera mengganti kata sandi bawaan (*default*) atau hanya memakai pola `NIM + tanggal lahir` pada akun **SIMAK**, **E-Learning**, dan **Silayar** membuka celah penyalahgunaan akun oleh rekan maupun pihak luar yang dapat mengubah KRS serta mengakses data akademik pribadi.

### Standar Autentikasi Modern NIST SP 800-63B & Password Manager
Pedoman autentikasi digital modern **NIST SP 800-63B** (Grassi et al., 2017) memperbarui paradigma keamanan kata sandi secara mendasar:
1. **Utamakan Panjang Frase Sandi (*Passphrase*), Bukan Sekadar Simbol Kaku:** Frase sandi panjang (minimal 12–16 karakter dari rangkaian kata unik, misalnya `SungaiMusi!74#KampusAman`) terbukti jauh lebih tangguh menahan *brute-force* dibanding sandi pendek 8 karakter yang dipaksa memuat simbol rumit namun akhirnya didaur ulang di banyak situs.
2. **Hindari Kata Sandi yang Pernah Bocor (*Breached Passwords*):** Jangan pernah menggunakan sandi populer, NIM, atau sandi yang pernah terdaftar pada insiden kebocoran data.
3. **Gunakan Password Manager Terenkripsi:** Simpan kredensial unik tiap layanan di dalam pengelola kata sandi terenkripsi agar Anda memiliki satu sandi berbeda untuk setiap akun tanpa membebani ingatan.

### Benteng MFA/2FA, Nilai Amanah, & Saluran Pelaporan Kampus
Mengacu pada Cheng & Wang (2022), kata sandi tunggal tidak lagi memadai tanpa **Multi-Factor Authentication (MFA/2FA)** berbasis aplikasi autentikator (TOTP). Walaupun sebagian mahasiswa mengeluhkan jeda beberapa detik saat memasukkan kode OTP (Berry, 2023), lapisan kedua ini menyelamatkan akun saat sandi utama bocor.

Dalam perspektif etika dan nilai keislaman, kredensial akun akademik adalah **Amanah**—kepercayaan yang wajib dijaga dengan penuh tanggung jawab dan tidak boleh diserahkan atau dilalaikan kepada pihak yang tidak berhak (Kemenag, 2019; Shihab, 2002). Apabila muncul kode OTP mendadak tanpa aktivitas login Anda, **tolak setiap permintaan OTP** dan segera laporkan ke **Helpdesk**, **Admin SIMAK**, **Admin Fakultas (FST)**, atau **PUSTIPD UIN Raden Fatah Palembang**.

### Daftar Referensi (APA 7)
- Alqahtani, H. (2022). Cybersecurity awareness based on software and E-mail security with statistical analysis. *Applied Sciences*, 12(5), 2589.
- Bang, Y., Lee, D. J., Bae, Y. S., & Ahn, J. H. (2012). Improving information security management: An analysis of ID–password usage and a new login vulnerability measure. *International Journal of Information Management*, 32(5), 409–418.
- Berry, H. (2023). Investigating student perceptions of multi-factor authentication in higher education. *Proceedings of the IEEE International Conference on Cyber Security and Digital Forensics (ISDFS)*.
- Cheng, Y., & Wang, H. (2022). Multi-factor authentication security evaluation in academic information systems. *Information*, 13(4), 192.
- Grassi, P. A., Fenton, J. L., Newton, E. M., Perlner, R. A., Regenscheid, A. R., Burr, W. E., Richer, J. P., Lefkovitz, N. B., Danker, J. M., Choong, Y.-Y., Greene, K. K., & Theofanos, M. F. (2017). *Digital identity guidelines: Authentication and lifecycle management* (NIST Special Publication 800-63B). National Institute of Standards and Technology.
- Hodhod, R., Wang, S., & Khan, S. (2023). Analyzing password mutation patterns against automated credential stuffing attacks. *Electronics*, 12(17), 3544.
- Kementerian Agama Republik Indonesia. (2019). *Al-Qur'an dan tafsirnya* (Edisi yang disempurnakan). Lajnah Pentashihan Mushaf Al-Qur'an.
- Shihab, M. Q. (2002). *Tafsir Al-Mishbah: Pesan, kesan dan keserasian Al-Qur'an*. Lentera Hati.
- Ur, B., Segreti, S. M., Bauer, L., Christin, N., Cranor, L. F., Komanduri, S., Kurilova, D., Mazurek, M. L., Melicher, W., & Shay, R. (2015). Measuring real-world accuracies and biases in modeling password guessability. *24th USENIX Security Symposium*, 463–481.
MATERI,
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'judul_modul' => 'Deteksi Phishing, Anatomi URL Palsu, & Rekayasa Sosial',
                'slug' => 'deteksi-phishing-dan-rekayasa-sosial',
                'ringkasan' => 'Teknik inspeksi URL 10 detik untuk membongkar domain tiruan SIMAK ber-HTTPS, bahaya berkas .apk, serta protokol Stop–Inspect–Verify berbasis prinsip Tabayyun.',
                'estimasi_menit' => 5,
                'urutan' => 2,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Rekayasa Sosial & 6 Pemicu Psikologis
Rekayasa sosial (*social engineering*) memanipulasi naluri manusia melalui *phishing* (situs/email tiruan), *smishing* (SMS/WhatsApp), *vishing* (telepon), dan *spear phishing*. Korban kerap lengah akibat *Overconfidence Syndrome*—merasa terlalu mahir teknologi untuk tertipu (Abbasi et al., 2016)—serta *Rasa Aman Semu* ketika melihat antarmuka login yang tampak rapi (Khudin et al., 2026).

> **Fakta Riset (Okokpujie et al., 2023; Mouncey & Ciobotaru, 2025; Scherb et al., 2023):** Sebanyak **65%** serangan *phishing* berawal dari mengeklik tautan pesan, **22,3%** menyasar platform media sosial, dan **lebih dari 60%** insiden kebocoran data melibatkan rekayasa sosial lewat 6 pemicu psikologis: **Urgensi**, **Kelangkaan (*FOMO*)**, **Otoritas**, **Intimidasi**, **Bukti Sosial**, dan **Keakraban**.

### Anatomi URL Palsu 10 Detik
Studi eksperimen pelatihan URL oleh Yasin et al. (2026) membuktikan bahwa teknik membaca struktur domain selama 10 detik mampu menaikkan akurasi deteksi *phishing* dari **52–80%** menjadi **83,4–95,6%**. Periksa 4 pola jebakan URL berikut sebelum mengetikkan kredensial:
1. **Subdomain Umpan vs Domain Utama:** Pada `https://simak.radenfatah.ac.id.verifikasi-akun.xyz`, teks `simak.radenfatah.ac.id` hanyalah subdomain umpan, sedangkan pemilik server sesungguhnya adalah domain utama di sebelah kiri garis miring jalur pertama, yaitu **`verifikasi-akun.xyz`**.
2. **Typosquatting:** Pelesetan satu huruf seperti `office356.com`, `amezon.com`, atau `radenfatab.ac.id`.
3. **Alamat IP Murni / Hosting Gratis:** Portal akademik tidak pernah memakai alamat IP angka mentah maupun domain gratis/murah seperti `.web.app`, `.online`, atau `.xyz` (misalnya `simak-radenfatah.xyz`).
4. **Mitos Ikon Gembok HTTPS:** Awalan `https://` dan ikon gembok hanya mengenkripsi lalu lintas data ke server tujuan—**bukan jaminan bahwa situs tersebut resmi dan bebas phishing**.

### Modus Kampus Indonesia & Risiko Perangkat Seluler
Sebagian besar pesan akademik dibuka mahasiswa melalui layar ponsel yang membatasi visibilitas alamat pengirim maupun URL lengkap.

> **Kasus Kampus & Temuan Indonesia (Ramadhan et al., 2022; Rizzoni et al., 2022):** Pesan berantai berkedok pencairan beasiswa, bantuan kuota, atau pemutakhiran akun **SIMAK** marak beredar di grup WhatsApp mahasiswa. Layar ponsel yang sempit meniadakan pratinjau *hover* tautan dan kerap dimanfaatkan pelaku untuk menyisipkan berkas berekstensi **`.apk`** (paket aplikasi Android penyadap SMS OTP).

### Protokol Stop–Inspect–Verify & Prinsip Tabayyun
Adaptasi protokol pertahanan Rizzoni et al. (2022) sejalan erat dengan prinsip **Tabayyun** dalam QS. Al-Hujurat ayat 6—yakni kewajiban meneliti kebenaran sumber berita secara kritis sebelum bertindak agar tidak menimbulkan kerugian (Kemenag, 2019; Shihab, 2002):
- **Stop (Tahan Kepanikan):** Jangan pernah login dari tautan pesan mendesak; ketik alamat resmi **SIMAK**, **E-Learning**, atau **Silayar** (`*.radenfatah.ac.id`) secara mandiri di peramban.
- **Inspect (Bedah Domain & Ekstensi):** Tolak berkas berekstensi **`.apk`** dari pengirim mana pun di pesan instan.
- **Verify (Tabayyun Lintas Kanal):** Konfirmasikan kebenaran pengumuman melalui **Helpdesk**, **Admin SIMAK**, **Admin Fakultas (FST)**, atau **PUSTIPD UIN Raden Fatah Palembang**.

### Daftar Referensi (APA 7)
- Abbasi, A., Zahedi, F. M., Zeng, D., & Chen, Y. (2016). Enhancing predictive analytics for anti-phishing by exploiting website genre information. *Journal of Management Information Systems*, 31(4), 109–157.
- Kementerian Agama Republik Indonesia. (2019). *Al-Qur'an dan tafsirnya* (QS. Al-Hujurat: 6). Lajnah Pentashihan Mushaf Al-Qur'an.
- Khudin, A., Pratama, R., & Sari, D. P. (2026). Evaluasi kerentanan kognitif dan rasa aman semu mahasiswa terhadap situs phishing akademik. *RIGGS: Journal of Artificial Intelligence and Digital Business*, 4(4).
- Mouncey, H., & Ciobotaru, A. (2025). Social engineering vectors targeting university students in digital ecosystems. *Journal of Economic Criminology*, 7.
- Okokpujie, K., Kennedy, C. G., & Noma-Osaghae, E. (2023). Empirical analysis of student susceptibility to social engineering attacks. *International Journal of Safety and Security Engineering (IJSDP)*, 18(1).
- Ramadhan, M. R., Saputra, H., & Nugroho, A. (2022). Analisis penyebaran phishing berkedok bantuan pendidikan di kalangan mahasiswa Indonesia. *KAMPRET Journal*, 1(2).
- Rizzoni, F., Magalini, S., Casaroli, A., Mari, P., Dixon, M., & Coventry, L. (2022). Phishing simulation exercise in a large academic hospital and university setting. *Digital Health*, 8.
- Scherb, C.,erse, L., & He, Y. (2023). Contemporary phishing delivery channels and messaging threat telemetry. *IEEE Access*, 11.
- Shihab, M. Q. (2002). *Tafsir Al-Mishbah: Pesan, kesan dan keserasian Al-Qur'an* (Vol. 13). Lentera Hati.
- Yasin, A., Fatima, R., Liu, L., & Wang, J. (2026). Ten-second URL anatomy training for improving anti-phishing detection accuracy. *International Journal of Information Security*, 25, 32.
MATERI,
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'judul_modul' => 'Perlindungan Privasi Digital, Jejak Media Sosial, & Izin Aplikasi',
                'slug' => 'perlindungan-privasi-data-dan-media-sosial',
                'ringkasan' => 'Mematahkan bias optimisme mahasiswa, mencegah spear phishing dari oversharing KTM/lokasi, serta menerapkan Least Privilege dan nilai Amanah atas data pribadi.',
                'estimasi_menit' => 4,
                'urutan' => 3,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Mematahkan Bias Optimisme Mahasiswa di Media Sosial
Privasi digital adalah hak dan kendali individu atas pengumpulan serta penyebaran data pribadinya di ruang digital (Alqahtani, 2022). Kerentanan terbesar mahasiswa justru muncul dari perasaan bahwa akun pribadinya tidak mungkin dilirik penyerang.

> **Fakta Riset (Haque et al., 2023; Alqahtani, 2022):** Studi Haque et al. (2023) di India mengungkapkan bahwa meskipun sekitar **60%** mahasiswa meragukan keamanan datanya di media sosial, hingga **80%** terjebak **bias optimisme** karena mengira perangkat atau akunnya *"tidak bernilai bagi peretas"*. Temuan Alqahtani (2022) juga mencatat **27%** mahasiswa menilai wajar mengunggah foto pribadi secara terbuka, **25%** menerima pertemanan orang asing, dan **23%** mencantumkan seluruh informasi pribadi di profil publik.

### Oversharing PII Pemicu Spear Phishing & Pencurian Identitas
Mengacu pada Mouncey & Ciobotaru (2025), unggahan terbuka seperti foto **Kartu Tanda Mahasiswa (KTM)**, lembar KRS **SIMAK**, NIM, tanggal lahir, dan lokasi keberadaan *real-time* dipanen penyerang untuk merancang **spear phishing** terarah maupun membobol verifikasi pemulihan akun. Literatur privasi (Armas & Taherdoost, 2025; Kurniawan et al., 2023) menegaskan tiga risiko utama: pencurian identitas finansial, pengambilalihan akun akademik/email, serta *doxing* yang mengancam keselamatan fisik.

### Prinsip Least Privilege pada Izin Aplikasi & Browser Hygiene
Terapkan prinsip **Least Privilege** atau hak akses minimum (Armas & Taherdoost, 2025): setujui hanya izin akses perangkat yang relevan langsung dengan fungsi aplikasi. Tolak aplikasi pembaca PDF, kalkulator, atau filter foto yang meminta izin **Daftar Kontak**, **Baca & Kirim SMS**, maupun **Lokasi Latar Belakang** karena berisiko menyadap kode OTP serta memanen daftar relasi Anda. Lengkapi dengan **Browser Hygiene** (Alqahtani, 2022): perbarui peramban rutin, hindari ekstensi tidak resmi, dan selalu *logout* dari **SIMAK / E-Learning** pada komputer bersama.

### Audit Privasi 5 Menit (Coping Appraisal) & Nilai Amanah
Berdasarkan *Protection Motivation Theory* khususnya penguatan *Coping Appraisal* (Wong et al., 2022; Ardhiyasa & Syamsuar, 2025), perlindungan diri sejalan dengan nilai **Amanah**—kesadaran etis menjaga kehormatan diri dan kerahasiaan data pribadi maupun data rekan yang tersimpan di perangkat kita (Kemenag, 2019; Shihab, 2002):
1. **Kunci Visibilitas Akun & Matikan Geotag Real-Time:** Batasi audiens unggahan pribadi dan tunda pembagian lokasi hingga meninggalkan tempat tersebut.
2. **Hapus Unggahan Dokumen Identitas:** Bersihkan arsip cerita/postingan yang memuat foto KTM, KTP, atau barcode/QR tiket.
3. **Tinjau Manajer Izin Ponsel:** Cabut izin SMS, Kontak, dan Lokasi selalu-aktif dari aplikasi non-esensial.
4. **Gunakan Jalur Pelaporan Resmi:** Laporkan penyalahgunaan identitas akademik melalui **Helpdesk**, **Admin Fakultas (FST)**, atau **PUSTIPD UIN Raden Fatah Palembang**.

### Daftar Referensi (APA 7)
- Alqahtani, H. (2022). Cybersecurity awareness based on software and E-mail security with statistical analysis. *Applied Sciences*, 12(5), 2589.
- Ardhiyasa, Y., & Syamsuar, D. (2025). Evaluating information security awareness and coping appraisal among university students. *Proceedings of the IEEE International Conference on Electrical Engineering, Computer Science and Informatics (EECSI)*.
- Armas, R., & Taherdoost, H. (2025). Mobile application permission risks and personal data protection practices. *Information*, 16(5), 336.
- Haque, A. B., Bhuiyan, M., & Islam, A. K. M. N. (2023). Optimism bias and privacy disclosure behavior on social networking sites among young adults. *Proceedings of the IEEE International Conference on Emerging Technologies and Networks (ETNCC)*.
- Kementerian Agama Republik Indonesia. (2019). *Al-Qur'an dan tafsirnya*. Lajnah Pentashihan Mushaf Al-Qur'an.
- Kurniawan, Y., Santoso, H. B., & Putra, P. O. H. (2023). Personal data protection awareness and digital footprint risks among Indonesian higher education students. *Sustainability*, 15(4).
- Mouncey, H., & Ciobotaru, A. (2025). Social engineering vectors targeting university students in digital ecosystems. *Journal of Economic Criminology*, 7.
- Shihab, M. Q. (2002). *Tafsir Al-Mishbah: Pesan, kesan dan keserasian Al-Qur'an*. Lentera Hati.
- Wong, L. W., Lee, V. H., Tan, G. W. H., Ooi, K. B., & Sohal, A. (2022). The role of cybersecurity and protection motivation theory in digital privacy behavior. *International Journal of Information Management*, 66.
MATERI,
            ],
        ];

        $slugAktif = array_column($daftarModul, 'slug');
        ModulEdukasi::query()->whereNotIn('slug', $slugAktif)->delete();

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
                'judul_skenario' => 'Evaluasi Passphrase NIST SP 800-63B & Risiko Sandi Bawaan SIMAK',
                'tipe_tampilan' => 'uji_sandi',
                'pengirim_tiruan' => 'Konsol Keamanan Akun SIMAK & Silayar',
                'url_tiruan' => 'https://simak.radenfatah.ac.id/pengaturan-sandi',
                'narasi_kasus' => 'Sejak semester awal, Anda belum mengganti kata sandi bawaan (default) akun SIMAK dan Silayar yang berpola NIM + tanggal lahir, serta memakai variasi sandi pendek yang sama ("Rafly05!") untuk E-Learning dan akun gim daring. Berdasarkan standar NIST SP 800-63B dan tanggung jawab menjaga akses akun, langkah mana yang paling tepat?',
                'catatan_indikator' => 'Indikator kunci & Nilai Amanah: (1) Standar NIST SP 800-63B menekankan panjang passphrase unik (>= 12 karakter) dan pencegahan pemakaian ulang sandi bocor dibanding sekadar sandi pendek bersimbol; (2) Menjaga kredensial SIMAK dari kelalaian sandi default adalah bentuk Amanah atas integritas data akademik; (3) Laporkan indikasi akses tidak sah ke Admin SIMAK atau PUSTIPD.',
                'urutan' => 1,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Tetap memakai sandi pendek "Rafly05!" untuk SIMAK, E-Learning, dan akun gim karena sudah memiliki huruf besar, angka, dan simbol.',
                        'adalah_benar' => false,
                        'bobot_skor' => 15,
                        'penjelasan_umpan_balik' => 'Kurang tepat. Menurut NIST SP 800-63B, sandi pendek yang didaur ulang di banyak layanan tetap sangat rentan terkena credential stuffing bila salah satu situs bocor.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Mengganti sandi menjadi NIM lengkap khusus untuk SIMAK dan Silayar saja agar tidak lupa.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! NIM adalah informasi terbuka di lingkungan kampus sehingga mengabaikan Amanah penjagaan akses akun pribadi.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Segera mengganti sandi default dengan passphrase panjang unik sesuai NIST SP 800-63B (misal: "SungaiMusi!74#KampusAman") dan menyimpannya di Password Manager.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Tepat sekali! Anda menerapkan standar passphrase panjang unik NIST SP 800-63B sekaligus menunaikan Amanah menjaga keamanan akun akademik SIMAK.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Membuat sandi baru lalu menitipkannya di grup chat kelas agar teman dapat membantu pengisian KRS.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Tidak aman. Menitipkan kredensial pribadi di grup obrolan melanggar prinsip Amanah dan kerahasiaan autentikasi.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $sandi->id,
                'kode_skenario' => 'SIM-02',
                'judul_skenario' => 'Benteng MFA/2FA & Penanganan Permintaan Kode OTP Mendadak',
                'tipe_tampilan' => 'uji_sandi',
                'pengirim_tiruan' => 'Pesan Masuk Mengaku Petugas Teknis Kampus',
                'url_tiruan' => 'https://sso.radenfatah.ac.id/keamanan-2fa',
                'narasi_kasus' => 'Ponsel Anda tiba-tiba menerima kode OTP 6 digit saat Anda tidak sedang login. Sesaat kemudian, seseorang menghubungi Anda mengaku petugas teknis dan meminta kode OTP tersebut dengan alasan "sinkronisasi pemeliharaan akun SIMAK dan E-Learning". Apa tindakan Anda?',
                'catatan_indikator' => 'Indikator kunci & Nilai Amanah: (1) Munculnya OTP tanpa aktivitas login menandakan kata sandi utama telah diketahui pihak lain; (2) Kode OTP adalah kunci Amanah pribadi—Helpdesk, Admin SIMAK, Admin Fakultas (FST), maupun PUSTIPD tidak pernah meminta OTP pengguna.',
                'urutan' => 2,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Segera memberikan kode OTP 6 digit tersebut supaya akun SIMAK tidak terkendala sinkronisasi.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sangat berbahaya! Menyerahkan kode OTP berarti melepas benteng 2FA dan membiarkan penyerang mengambil alih akun Anda.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menolak memberikan OTP, memutus komunikasi, segera mengganti kata sandi utama, memastikan 2FA Authenticator aktif, dan melapor ke Helpdesk/PUSTIPD.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Keputusan sangat tepat! Anda menjaga Amanah kerahasiaan kode OTP, memutus pembajakan sesi dengan mengganti sandi, serta melapor ke saluran resmi Helpdesk/PUSTIPD.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mematikan fitur 2FA di pengaturan akun karena merasa terganggu oleh notifikasi kode OTP.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Salah langkah. Menonaktifkan 2FA justru membuka pintu penuh bagi pelaku yang sudah mengantongi kata sandi Anda.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengirimkan tangkapan layar SMS OTP kepada penelepon untuk menanyakan keaslian pesan tersebut.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Tangkapan layar tetap mengekspos 6 angka OTP aktif yang langsung dapat digunakan pelaku.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'kode_skenario' => 'SIM-03',
                'judul_skenario' => 'Pesan WhatsApp Pengumuman Beasiswa dengan Mockup Lampiran .APK',
                'tipe_tampilan' => 'pesan_chat',
                'pengirim_tiruan' => '+62 813-9900-4412 (Admin Beasiswa Kampus)',
                'url_tiruan' => 'Mockup Berkas: Daftar_Penerima_Beasiswa_2026.apk (4.8 MB)',
                'narasi_kasus' => 'Anda menerima pesan WhatsApp dari nomor pribadi tidak dikenal: "Selamat! NIM Anda masuk kuota pencairan Beasiswa Semester Ini. Batas konfirmasi pukul 15.00 WIB hari ini agar dana tidak hangus. Buka daftar penerima melalui berkas Daftar_Penerima_Beasiswa_2026.apk terlampir." Bagaimana tindakan Anda?',
                'catatan_indikator' => 'Indikator kunci & Prinsip Tabayyun: (1) Pemicu psikologis urgensi & kelangkaan dari nomor pribadi tidak resmi; (2) Berkas .apk adalah installer aplikasi berbahaya penyadap SMS OTP, bukan dokumen resmi (.pdf); (3) Terapkan prinsip Tabayyun (verifikasi kritis lintas kanal) ke Admin Fakultas (FST), Helpdesk, atau PUSTIPD sebelum bertindak.',
                'urutan' => 3,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Langsung membuka dan memasang berkas .apk tersebut sebelum batas waktu pukul 15.00 WIB habis.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Memasang berkas .apk dari pesan instan tanpa Tabayyun dapat menginfeksi ponsel dengan malware penyadap SMS OTP.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Meneruskan pesan beserta lampiran .apk ke grup WhatsApp angkatan agar teman-teman ikut mengecek.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Kurang bijak. Menyebarkan pesan belum terverifikasi bertentangan dengan prinsip Tabayyun dan membahayakan perangkat rekan seangkatan.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Menolak membuka berkas .apk, melakukan Tabayyun (verifikasi resmi) ke Admin Fakultas (FST)/Helpdesk/portal resmi kampus, serta memblokir pengirim.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Tepat sekali! Anda mengamalkan prinsip Tabayyun (Stop–Inspect–Verify): menolak berkas .apk mencurigakan dan memverifikasi informasi melalui saluran resmi kampus.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Membalas pesan dengan mengirimkan foto KTM, nomor rekening, dan sandi Silayar untuk verifikasi manual.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Berisiko tinggi. Menyerahkan identitas dan kredensial Silayar ke pengirim tak dikenal memicu pencurian identitas dan pembobolan akun.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'kode_skenario' => 'SIM-04',
                'judul_skenario' => 'Inspeksi Halaman Login Palsu Ber-HTTPS pada Domain Tiruan',
                'tipe_tampilan' => 'halaman_login',
                'pengirim_tiruan' => 'Pesan Grup: Tautan Pemutakhiran Akun Akademik',
                'url_tiruan' => 'https://simak-radenfatah.xyz/auth/login-mahasiswa',
                'narasi_kasus' => 'Dari sebuah tautan pesan grup, peramban Anda menampilkan halaman login berawalan gembok HTTPS pada alamat fiktif "https://simak-radenfatah.xyz/auth/login-mahasiswa" yang meminta NIM serta kata sandi SIMAK dengan peringatan akun akan dinonaktifkan. Apa keputusan Anda?',
                'catatan_indikator' => 'Indikator kunci & Prinsip Tabayyun: (1) Domain utama "simak-radenfatah.xyz" memakai TLD .xyz di luar domain resmi kampus (*.radenfatah.ac.id); (2) Gembok HTTPS hanya mengenkripsi koneksi dan bukan jaminan situs resmi; (3) Terapkan Tabayyun dengan memeriksa domain utama dan melapor ke Admin SIMAK atau PUSTIPD.',
                'urutan' => 4,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Langsung mengetikkan NIM dan kata sandi SIMAK karena sudah ada awalan https:// dan ikon gembok aman.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Keliru! Ikon gembok HTTPS pada domain .xyz tetap mengirimkan NIM dan sandi SIMAK Anda langsung ke server pelaku phishing.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menutup halaman tiruan tanpa mengisi data, mengetik mandiri alamat resmi *.radenfatah.ac.id, serta melakukan Tabayyun/lapor ke Admin SIMAK atau PUSTIPD.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Luar biasa! Anda membedah domain utama secara kritis (Tabayyun), tidak tertipu mitos gembok HTTPS, dan melaporkan tautan berbahaya ke Admin SIMAK/PUSTIPD.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mencoba login menggunakan email utama dan kata sandi pribadi terlebih dahulu pada halaman tersebut.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sama berbahayanya! Memasukkan kredensial email utama di halaman phishing membocorkan akses pemulihan seluruh akun Anda.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Memasukkan NIM asli dan kata sandi E-Learning untuk mengetes apakah formulir tersebut asli.',
                        'adalah_benar' => false,
                        'bobot_skor' => 15,
                        'penjelasan_umpan_balik' => 'Tidak aman. Formulir phishing merekam setiap masukan yang diketikkan sehingga kredensial E-Learning Anda ikut tercuri.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'kode_skenario' => 'SIM-05',
                'judul_skenario' => 'Oversharing Foto KTM & Lokasi Real-Time Pemicu Spear Phishing',
                'tipe_tampilan' => 'privasi_akun',
                'pengirim_tiruan' => 'Antarmuka Unggah Cerita Publik (@mahasiswa_si)',
                'url_tiruan' => 'https://sosmed.id/unggah-cerita-publik',
                'narasi_kasus' => 'Anda hendak mengunggah foto Kartu Tanda Mahasiswa (KTM) beserta lembar KRS SIMAK yang menampilkan nama lengkap, NIM, tanggal lahir, serta menandai lokasi tempat kos secara real-time di akun media sosial Publik. Langkah mana yang paling tepat?',
                'catatan_indikator' => 'Indikator kunci & Nilai Amanah: (1) Eksposur PII (KTM, NIM, tanggal lahir, lokasi real-time) memicu serangan spear phishing terarah dan pencurian identitas; (2) Menjaga kerahasiaan data diri merupakan bentuk Amanah perlindungan keselamatan pribadi.',
                'urutan' => 5,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Mengunggah foto KTM utuh dan lokasi kos secara publik karena merasa akun mahasiswa bukan sasaran peretas.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sangat berisiko! Bias optimisme ini memudahkan penyerang memanen PII Anda untuk menyusun spear phishing maupun penipuan identitas.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menutup foto wajah saja, tetapi membiarkan NIM, tanggal lahir, dan titik lokasi kos real-time tetap terlihat publik.',
                        'adalah_benar' => false,
                        'bobot_skor' => 20,
                        'penjelasan_umpan_balik' => 'Belum aman. Kombinasi NIM, tanggal lahir, dan koordinat tempat tinggal tetap dapat dieksploitasi untuk pembobolan akun dan doxing.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Menahan diri dari mengunggah dokumen identitas (KTM/KRS), mematikan geotag lokasi kos real-time, serta membatasi visibilitas akun.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Sangat tepat! Anda menjalankan Amanah perlindungan data pribadi dan mencegah kebocoran PII yang dapat memicu spear phishing.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengunggahnya secara publik sekarang lalu berencana menghapusnya beberapa jam kemudian.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Tidak efektif. Unggahan publik dapat disalin atau diindeks bot pengumpul data dalam hitungan detik sejak tayang.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'kode_skenario' => 'SIM-06',
                'judul_skenario' => 'Audit Izin Akses Aplikasi Berlebihan & Amanah Data Kontak',
                'tipe_tampilan' => 'privasi_akun',
                'pengirim_tiruan' => 'Dialog Izin Sistem Ponsel — "GlowFilter Cam Pro"',
                'url_tiruan' => 'permission://android.os/glowfilter-cam-pro',
                'narasi_kasus' => 'Aplikasi edit foto baru "GlowFilter Cam Pro" meminta empat izin akses sekaligus saat dibuka: (1) Galeri Foto, (2) Daftar Kontak Telepon, (3) Baca & Kirim SMS, serta (4) Lokasi Presisi di Latar Belakang. Keputusan mana yang selaras dengan prinsip Least Privilege?',
                'catatan_indikator' => 'Indikator kunci & Nilai Amanah: (1) Prinsip Least Privilege mewajibkan penolakan izin SMS, Kontak, dan Lokasi latar belakang yang tidak relevan dengan fungsi edit foto; (2) Daftar kontak di ponsel Anda memuat nomor dosen dan rekan yang menjadi Amanah untuk tidak dibocorkan ke aplikasi pihak ketiga.',
                'urutan' => 6,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Menekan "Izinkan Semua" agar fitur filter foto langsung dapat dipakai.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Mengizinkan Baca SMS dan Kontak membuka celah penyadapan kode OTP serta kebocoran ratusan nomor kontak rekan Anda.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menolak izin yang tidak relevan (SMS, Kontak, Lokasi latar belakang), dan membatalkan pemasangan aplikasi bila tetap memaksa meminta akses sensitif.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Keputusan cerdas! Anda menerapkan prinsip Least Privilege sekaligus menjaga Amanah kerahasiaan SMS OTP dan data kontak di perangkat Anda.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mengizinkan akses Kontak dan SMS sementara waktu selama mengedit foto saja.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Kurang tepat. Begitu izin diberikan, seluruh buku kontak dan pesan SMS dapat langsung disalin ke server aplikasi dalam hitungan detik.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengizinkan Daftar Kontak dan Lokasi Latar Belakang, asalkan menolak izin Baca SMS.',
                        'adalah_benar' => false,
                        'bobot_skor' => 25,
                        'penjelasan_umpan_balik' => 'Masih berisiko. Pemindaian daftar kontak dan pelacakan lokasi terus-menerus sama sekali tidak relevan bagi fungsi pengeditan foto.',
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

        // 15 Butir KAB Resmi (Sinkron 100% dengan Lampiran 2 Proposal Penelitian FINAL-v5)
        $daftarPertanyaanKab = [
            // Dimensi Knowledge — Tes Objektif Benar/Salah (K1 - K5)
            [
                'kode_butir' => 'K1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'objektif_bs',
                'kunci_benar' => true,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Password Mgmt',
                'teks_pertanyaan' => 'Menggunakan frase sandi (passphrase) panjang yang unik di setiap akun serta menghindari kata sandi yang pernah bocor lebih efektif menjaga akun daripada memakai sandi pendek berkarakter simbol yang digunakan ulang di banyak layanan.',
                'urutan' => 1,
            ],
            [
                'kode_butir' => 'K2',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'objektif_bs',
                'kunci_benar' => false,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Internet Use',
                'teks_pertanyaan' => 'Situs web yang menampilkan awalan https:// dan ikon gembok di peramban pasti merupakan situs resmi yang aman dari serangan phishing.',
                'urutan' => 2,
            ],
            [
                'kode_butir' => 'K3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'objektif_bs',
                'kunci_benar' => false,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Email/Messaging',
                'teks_pertanyaan' => 'Alamat URL https://simak.radenfatah.ac.id.verifikasi-akun.xyz dimiliki oleh domain resmi radenfatah.ac.id.',
                'urutan' => 3,
            ],
            [
                'kode_butir' => 'K4',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'objektif_bs',
                'kunci_benar' => true,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Auth / 2FA',
                'teks_pertanyaan' => 'Autentikasi Dua Faktor (2FA) membantu mencegah pengambilalihan akun meskipun kata sandi utama telah diketahui pihak lain.',
                'urutan' => 4,
            ],
            [
                'kode_butir' => 'K5',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'objektif_bs',
                'kunci_benar' => true,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Social Media/Privacy',
                'teks_pertanyaan' => 'Mengunggah foto KTM, tanggal lahir, atau lokasi waktu nyata secara publik di media sosial dapat dimanfaatkan penyerang untuk rekayasa sosial terarah (spear phishing).',
                'urutan' => 5,
            ],

            // Dimensi Attitude — Likert 1-5 (A1 & A5 REVERSE-CODED; A5 kategori_ancaman_id = NULL)
            [
                'kode_butir' => 'A1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'attitude',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => true,
                'area_fokus_haisq' => 'Password Mgmt',
                'teks_pertanyaan' => 'Menurut saya, menggunakan satu kata sandi yang sama untuk beberapa akun tidak berisiko selama kata sandi tersebut sulit ditebak.',
                'urutan' => 6,
            ],
            [
                'kode_butir' => 'A2',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'attitude',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Email/Messaging [Tabayyun]',
                'teks_pertanyaan' => 'Saya merasa perlu bersikap kritis (tabayyun) terhadap pesan mendesak yang mengatasnamakan pihak kampus sebelum mengambil tindakan.',
                'urutan' => 7,
            ],
            [
                'kode_butir' => 'A3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'attitude',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Internet Use',
                'teks_pertanyaan' => 'Menurut saya, memeriksa nama domain utama pada alamat URL sebelum memasukkan kredensial merupakan langkah penting yang tidak merepotkan.',
                'urutan' => 8,
            ],
            [
                'kode_butir' => 'A4',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'attitude',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Mobile/Privacy [Amanah]',
                'teks_pertanyaan' => 'Saya memandang pembatasan izin akses aplikasi (permissions) sebagai bentuk tanggung jawab (amanah) untuk menjaga kerahasiaan data pribadi.',
                'urutan' => 9,
            ],
            [
                'kode_butir' => 'A5',
                'kategori_ancaman_id' => null,
                'dimensi' => 'attitude',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => true,
                'area_fokus_haisq' => 'Perceived Vuln. (Umum)',
                'teks_pertanyaan' => 'Sebagai mahasiswa Sistem Informasi, akun pribadi saya kecil kemungkinannya menjadi sasaran serangan siber dibandingkan akun pejabat atau perusahaan.',
                'urutan' => 10,
            ],

            // Dimensi Behavior — Likert 1-5 (B2 REVERSE-CODED)
            [
                'kode_butir' => 'B1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'behavior',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Password Mgmt',
                'teks_pertanyaan' => 'Saya menggunakan kata sandi yang berbeda antara akun akademik/email utama dengan akun media sosial atau layanan pihak ketiga lainnya.',
                'urutan' => 11,
            ],
            [
                'kode_butir' => 'B2',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'behavior',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => true,
                'area_fokus_haisq' => 'Internet Use',
                'teks_pertanyaan' => 'Saya langsung mengeklik tautan portal akademik atau informasi beasiswa dari grup pesan apabila tampilan dan bahasanya tampak meyakinkan.',
                'urutan' => 12,
            ],
            [
                'kode_butir' => 'B3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'behavior',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Incident Reporting [Tabayyun]',
                'teks_pertanyaan' => 'Ketika menerima pesan mencurigakan yang mengatasnamakan pihak kampus, saya memverifikasinya terlebih dahulu melalui saluran resmi (Helpdesk, Admin SIMAK, Admin FST, atau PUSTIPD).',
                'urutan' => 13,
            ],
            [
                'kode_butir' => 'B4',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'behavior',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Auth / 2FA',
                'teks_pertanyaan' => 'Saya telah mengaktifkan Autentikasi Dua Faktor (2FA) pada akun email utama saya.',
                'urutan' => 14,
            ],
            [
                'kode_butir' => 'B5',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'behavior',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => null,
                'skor_terbalik' => false,
                'area_fokus_haisq' => 'Mobile/Privacy',
                'teks_pertanyaan' => 'Saya meninjau relevansi izin akses (kontak, lokasi, SMS, atau galeri) sebelum menyetujui pemasangan aplikasi baru di perangkat saya.',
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
