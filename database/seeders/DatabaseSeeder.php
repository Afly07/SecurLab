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
     * Isi data awal Sistem Informasi SecurLab v2.0 sesuai spesifikasi PRD & Korpus Riset 2022–2026.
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
                'nama_kategori' => 'Manajemen Kata Sandi & MFA/2FA',
                'deskripsi' => 'Arsitektur passphrase kuat yang unik pada SIMAK, E-Learning, dan Silayar, penghindaran kata sandi bawaan (default), serta benteng Multi-Factor Authentication (MFA/2FA).',
                'urutan' => 1,
            ]
        );

        $phishing = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'PHISHING'],
            [
                'nama_kategori' => 'Deteksi Phishing & Rekayasa Sosial',
                'deskripsi' => 'Inspeksi anatomi URL tiruan portal SIMAK, deteksi manipulasi psikologis dan berkas berbahaya (.apk) di pesan instan, serta protokol verifikasi resmi ke Helpdesk/PUSTIPD.',
                'urutan' => 2,
            ]
        );

        $privasi = KategoriAncaman::query()->updateOrCreate(
            ['kode_kategori' => 'PRIVASI'],
            [
                'nama_kategori' => 'Perlindungan Privasi Digital & Media Sosial',
                'deskripsi' => 'Pengendalian eksposur data identitas pribadi (KTM/NIM), mitigasi spear phishing akibat oversharing lokasi real-time, serta prinsip Least Privilege pada izin aplikasi.',
                'urutan' => 3,
            ]
        );

        $daftarModul = [
            [
                'kategori_ancaman_id' => $sandi->id,
                'judul_modul' => 'Arsitektur Kata Sandi Kuat, Bahaya Daur Ulang, & Benteng MFA/2FA',
                'slug' => 'arsitektur-kata-sandi-kuat-dan-benteng-2fa',
                'ringkasan' => 'Kajian empiris mengapa kebiasaan mempertahankan sandi bawaan (default) dan daur ulang sandi memicu pengambilalihan akun SIMAK/E-Learning, serta strategi Passphrase >= 12 karakter dan MFA/2FA.',
                'estimasi_menit' => 5,
                'urutan' => 1,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Ilusi Keamanan & Kebiasaan Berisiko Mahasiswa
Kata sandi merupakan lapisan autentikasi pertama yang melindungi identitas akademik dan pribadi, namun paling sering melemah akibat kecenderungan pengguna mengutamakan kenyamanan dibanding keamanan (*convenience over security*). Banyak mahasiswa mengira modifikasi kecil pada kata sandi lama sudah cukup menghalau peretasan otomatis.

> **Fakta Riset (Alqahtani, 2022; Bang et al., 2012; Ur et al., 2015, 2016):** Pada survei terhadap 450 mahasiswa, **39%** menggunakan ulang kata sandi lama untuk akun baru, **30%** cenderung memakai satu sandi tunggal lintas layanan, dan **66%** menilai penggunaan sandi panjang unik di tiap akun merepotkan. Literatur lain mencatat **80%** pengguna mempertahankan sandi lama bila memungkinkan (Bang et al., 2012), lebih dari **12%** menyisipkan tanggal lahir atau nomor HP, dan pengguna kerap keliru mengira tambahan 1 angka atau tanda `!` di akhir sandi sudah memadai (Ur et al., 2015, 2016).

### Efek Domino Daur Ulang Sandi & Risiko Sandi Bawaan Kampus
Ketika sebuah platform eksternal (seperti situs gim, forum, atau toko daring) mengalami kebocoran basis data (*data breach*), penyerang menjalankan serangan **Credential Stuffing**—menguji jutaan pasangan email dan kata sandi bocor tersebut secara otomatis ke layanan lain, termasuk portal akademik. Memodifikasi hanya 1–2 karakter dari kata sandi lama tetap sangat rentan ditembus algoritma mutasi kamus modern (Hodhod et al., 2023).

> **Kasus Kampus (SIMAK, E-Learning, & Silayar):** Di lingkungan kampus, kebiasaan mahasiswa yang **tidak segera mengganti kata sandi bawaan (*default*)** atau hanya menggunakan pola `NIM + tanggal lahir` pada akun **SIMAK**, **E-Learning**, dan **Silayar** sangat berisiko memicu penyalahgunaan akun—baik oleh pihak asing maupun rekan sendiri yang mengetahui pola kredensial dasar tersebut.

### Standar Passphrase >= 12 Karakter & Password Manager
Mengacu pada panduan keamanan autentikasi modern (Stobert & Biddle, 2014; Alqahtani, 2022), kata sandi yang tangguh wajib memenuhi prinsip berikut:
1. **Panjang minimal 12 karakter:** Kombinasikan huruf besar, huruf kecil, angka, dan simbol menggunakan teknik **Passphrase** 3–4 kata acak yang mudah divisualisasikan namun memiliki entropi tinggi, misalnya: `SungaiMusi!74#Kampus`.
2. **Satu Layanan, Satu Sandi Unik:** Pisahkan secara mutlak kata sandi akun **SIMAK / Silayar** dari kata sandi media sosial maupun layanan hiburan.
3. **Gunakan Password Manager Terenkripsi:** Manfaatkan pengelola kata sandi terenkripsi agar Anda tidak terbebani menghafal puluhan kata sandi unik dan tidak menyimpannya di catatan terbuka.

### Benteng Lapis Kedua: Multi-Factor Authentication (MFA/2FA)
Mengutip Cheng & Wang (2022) serta Boonkrong (2021), kata sandi tunggal tidak lagi cukup untuk menjamin *identity assurance*. **Multi-Factor Authentication (MFA/2FA)** berbasis aplikasi autentikator (*Time-based One-Time Password* / TOTP) mewajibkan dua bukti independen (*sesuatu yang Anda ketahui* + *perangkat yang Anda kuasai*), sehingga menghalau pencurian kredensial sekaligus memberi peringatan dini saat ada percobaan masuk tidak sah.

Meskipun sebagian mahasiswa mengeluhkan jeda waktu beberapa detik saat memasukkan kode MFA (Berry, 2023), hambatan mikro tersebut jauh lebih kecil dibanding kerugian pemulihan akun akademik yang diretas. Apabila Anda menerima kode OTP mendadak tanpa merasa login atau mendapati akses mencurigakan, **tolak setiap permintaan kode OTP** dan segera laporkan insiden melalui saluran resmi: **Admin SIMAK**, **Helpdesk**, **Admin Fakultas (FST)**, atau **PUSTIPD UIN Raden Fatah Palembang**.

### Daftar Referensi (APA 7)
- Alqahtani, H. (2022). Cybersecurity awareness based on software and E-mail security with statistical analysis. *Applied Sciences*, 12(5), 2589.
- Bang, Y., Lee, D. J., Bae, Y. S., & Ahn, J. H. (2012). Improving information security management: An analysis of ID–password usage and a new login vulnerability measure. *International Journal of Information Management*, 32(5), 409–418.
- Berry, H. (2023). Investigating student perceptions of multi-factor authentication in higher education. *Proceedings of the IEEE International Conference on Cyber Security and Digital Forensics (ISDFS)*.
- Boonkrong, S. (2021). *Authentication and access control: Practical cryptography methods and tools*. Apress.
- Cheng, Y., & Wang, H. (2022). Multi-factor authentication security evaluation in academic information systems. *Information*, 13(4), 192.
- Hodhod, R., Wang, S., & Khan, S. (2023). Analyzing password mutation patterns against automated credential stuffing attacks. *Electronics*, 12(17), 3544.
- Stobert, E., & Biddle, R. (2014). The password life cycle: User behaviour in managing passwords. *Proceedings of the Tenth USENIX Symposium on Usable Privacy and Security (SOUPS)*, 243–255.
- Ur, B., Segreti, S. M., Bauer, L., Christin, N., Cranor, L. F., Komanduri, S., Kurilova, D., Mazurek, M. L., Melicher, W., & Shay, R. (2015). Measuring real-world accuracies and biases in modeling password guessability. *24th USENIX Security Symposium*, 463–481.
MATERI,
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'judul_modul' => 'Deteksi Phishing, Anatomi URL Palsu, & Rekayasa Sosial',
                'slug' => 'deteksi-phishing-dan-rekayasa-sosial',
                'ringkasan' => 'Teknik inspeksi URL 10 detik untuk mengenali domain tiruan SIMAK ber-HTTPS, bahaya berkas .apk pada pesan WhatsApp, dan protokol verifikasi lintas kanal.',
                'estimasi_menit' => 5,
                'urutan' => 2,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Mengapa Rekayasa Sosial Menyerang Naluri, Bukan Perangkat Lunak
Rekayasa sosial (*social engineering*) adalah teknik manipulasi psikologis untuk memancing korban menyerahkan data rahasia atau menjalankan instruksi berbahaya melalui **phishing** (email/situs palsu), **smishing** (SMS/WhatsApp), **vishing** (panggilan telepon), hingga **spear phishing** yang ditargetkan secara personal. Dalam literatur perilaku siber, korban sering terjebak akibat *Overconfidence Syndrome*—merasa dirinya terlalu mahir untuk tertipu (Abbasi et al., 2016)—serta *Rasa Aman Semu* saat melihat tampilan visual yang tampak meyakinkan (Khudin et al., 2026).

> **Fakta Riset (Okokpujie et al., 2023; Mouncey & Ciobotaru, 2025; Scherb et al., 2023):** Sebanyak **65%** serangan *phishing* berawal dari mengeklik tautan di dalam pesan, **22,3%** menyasar platform media sosial, dan **lebih dari 60%** insiden kebocoran data melibatkan rekayasa sosial yang mengeksploitasi 6 pemicu psikologis utama: **Urgensi**, **Kelangkaan (*FOMO*)**, **Otoritas**, **Intimidasi**, **Bukti Sosial**, dan **Keakraban**.

### Bedah Anatomi URL Palsu (Teknik Inspeksi 10 Detik)
Eksperimen pelatihan inspeksi URL oleh Yasin et al. (2025/2026) membuktikan bahwa kebiasaan membaca struktur domain secara sistematis mampu meningkatkan akurasi deteksi *phishing* peserta dari **52–80%** menjadi **83,4–95,6%**. Sebelum memasukkan NIM dan kata sandi, periksa empat pola penipuan URL berikut:
1. **Subdomain Umpan vs Domain Utama:** Pada alamat `https://simak.radenfatah.ac.id.verifikasi.xyz/login`, bagian `simak.radenfatah.ac.id` hanyalah subdomain umpan, sedangkan pemilik server sebenarnya adalah domain paling kanan sebelum garis miring pertama, yakni **`verifikasi.xyz`**.
2. **Typosquatting (Pelesetan Ejaan):** Mengganti satu huruf agar sekilas identik di layar kecil, seperti `office356.com`, `amezon.com`, atau `radenfatab.ac.id`.
3. **Alamat IP Murni atau Hosting Gratis:** Portal resmi kampus tidak pernah meminta kredensial melalui alamat angka IP mentah atau domain gratis seperti `.web.app`, `.online`, maupun `.xyz` (contoh: `simak-radenfatah.xyz`).
4. **Mitos Ikon Gembok HTTPS:** Ikon gembok `https://` hanya berarti jalur komunikasi ke server tujuan dienkripsi—**bukan bukti bahwa situs tersebut milik UIN Raden Fatah Palembang**. Pelaku *phishing* dapat menerbitkan sertifikat HTTPS gratis dalam hitungan menit.

### Modus Populer di Kampus & Risiko Perangkat Seluler
Mahasiswa sangat sering mengakses informasi akademik dari ponsel di sela perkuliahan, sehingga kerentanan antarmuka seluler menjadi sasaran utama penipu.

> **Kasus Kampus & Temuan Indonesia (Ramadhan et al., 2022; Rizzoni et al., 2022):** Tautan *phishing* berkedok bantuan kuota, verifikasi KRS **SIMAK**, atau pencairan beasiswa menyebar sangat cepat melalui penerusan pesan di grup WhatsApp angkatan dan media sosial. Pada perangkat seluler, layar yang sempit memotong alamat domain panjang dan meniadakan fitur *hover* pratinjau tautan—sehingga jebakan situs login palsu maupun lampiran berbahaya berekstensi **`.apk`** (aplikasi pencuri SMS OTP) menjadi berkali lipat lebih mematikan.

### Protokol Verifikasi Lintas Kanal (Stop – Inspect – Verify)
Adaptasi protokol pertahanan Rizzoni et al. (2022) yang selaras dengan prinsip *tabayyun* (verifikasi kritis terhadap sumber berita) mewajibkan tiga langkah disiplin:
- **Stop (Tahan Reaksi Emosional):** Jangan pernah login ke **SIMAK**, **E-Learning**, atau **Silayar** dari tautan pesan bernada mengancam/mendesak. Buka peramban baru dan ketik alamat resmi `*.radenfatah.ac.id` secara mandiri.
- **Inspect (Periksa Ekstensi & Domain):** Tolak mentah-mentah pembukaan atau pemasangan berkas **`.apk`** yang dikirim lewat pesan instan; pengumuman resmi akademik selalu berbentuk dokumen `.pdf` di portal resmi.
- **Verify (Konfirmasi Lintas Kanal):** Bila menerima pesan meragukan yang mengatasnamakan kampus, konfirmasikan langsung ke **Helpdesk**, **Admin SIMAK**, **Admin Fakultas (FST)**, atau **PUSTIPD UIN Raden Fatah Palembang**.

### Daftar Referensi (APA 7)
- Abbasi, A., Zahedi, F. M., Zeng, D., & Chen, Y. (2016). Enhancing predictive analytics for anti-phishing by exploiting website genre information. *Journal of Management Information Systems*, 31(4), 109–157.
- Khudin, A., Pratama, R., & Sari, D. P. (2026). Evaluasi kerentanan kognitif dan rasa aman semu mahasiswa terhadap situs phishing akademik. *RIGGS: Journal of Artificial Intelligence and Digital Business*, 4(4).
- Mouncey, H., & Ciobotaru, A. (2025). Social engineering vectors targeting university students in digital ecosystems. *Journal of Economic Criminology*, 7.
- Okokpujie, K., Kennedy, C. G., & Noma-Osaghae, E. (2023). Empirical analysis of student susceptibility to social engineering attacks. *International Journal of Safety and Security Engineering (IJSDP)*, 18(1).
- Ramadhan, M. R., Saputra, H., & Nugroho, A. (2022). Analisis penyebaran phishing berkedok bantuan pendidikan di kalangan mahasiswa Indonesia. *KAMPRET Journal*, 1(2).
- Rizzoni, F., Magalini, S., Casaroli, A., Mari, P., Dixon, M., & Coventry, L. (2022). Phishing simulation exercise in a large academic hospital and university setting. *Digital Health*, 8.
- Scherb, C.,erse, L., & He, Y. (2023). Contemporary phishing delivery channels and messaging threat telemetry. *IEEE Access*, 11.
- Yasin, A., Fatima, R., Liu, L., & Wang, J. (2026). Ten-second URL anatomy training for improving anti-phishing detection accuracy. *International Journal of Information Security*, 25, 32.
MATERI,
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'judul_modul' => 'Perlindungan Privasi Digital, Jejak Media Sosial, & Izin Aplikasi',
                'slug' => 'perlindungan-privasi-data-dan-media-sosial',
                'ringkasan' => 'Mematahkan bias optimisme di media sosial, mencegah spear phishing dari eksposur KTM/lokasi real-time, serta audit izin aplikasi dengan prinsip Least Privilege.',
                'estimasi_menit' => 4,
                'urutan' => 3,
                'status_aktif' => true,
                'konten_materi' => <<<'MATERI'
### Mematahkan Bias Optimisme: Data Mahasiswa Sangat Bernilai
Privasi digital adalah kendali penuh seseorang atas siapa, kapan, dan sejauh mana pihak lain diizinkan mengakses informasi pribadinya di ruang siber (Alqahtani, 2022). Banyak mahasiswa mengabaikan pengaturan privasi karena terjebak anggapan keliru bahwa hanya pejabat atau tokoh besar yang diincar penjahat siber.

> **Fakta Riset (Haque et al., 2023; Alqahtani, 2022):** Meskipun sekitar **60%** mahasiswa meragukan keamanan datanya di media sosial, hingga **80%** terjebak **bias optimisme** karena merasa perangkat atau akunnya *"tidak bernilai bagi peretas"*. Selain itu, **27%** masih menilai wajar mengunggah foto pribadi secara terbuka, **25%** menerima permintaan pertemanan orang asing tanpa verifikasi, dan **23%** mencantumkan seluruh informasi pribadi secara publik di profil.

### Bagaimana Oversharing Memicu Spear Phishing & Pencurian Identitas
Merujuk Mouncey & Ciobotaru (2025) serta literatur *Personally Identifiable Information* (PII), unggahan terbuka di media sosial seperti foto **Kartu Tanda Mahasiswa (KTM)**, KTP, lembar KRS **SIMAK**, tanggal lahir, lokasi tempat tinggal *real-time*, dan jadwal kuliah dipanen secara sistematis oleh pelaku kejahatan siber. Potongan informasi tersebut dirangkai untuk menyusun serangan **spear phishing** yang sangat meyakinkan atau menebak pertanyaan keamanan pemulihan akun.

Literatur keamanan privasi (Armas & Taherdoost, 2025; Kurniawan et al., 2023) merangkum tiga dampak serius kebocoran PII mahasiswa:
1. **Pencurian Identitas (*Identity Theft*):** Penyalahgunaan foto dokumen identitas untuk registrasi pinjaman daring ilegal atau penipuan atas nama korban.
2. **Kerugian Finansial & Pengambilalihan Akun:** Pembobolan akses email, dompet digital, hingga akun akademik **SIMAK / Silayar**.
3. **Kerusakan Reputasi Akademik-Profesional & *Doxing*:** Penyebaran alamat kos dan data keluarga yang mengancam keselamatan fisik.

### Prinsip Least Privilege pada Izin Aplikasi & Keamanan Peramban
Saat memasang aplikasi baru di ponsel, terapkan prinsip **Least Privilege** atau hak akses minimum (Armas & Taherdoost, 2025): berikan hanya izin yang mutlak dibutuhkan oleh fungsi inti aplikasi. Aplikasi pengedit foto, pembaca PDF, atau kalkulator **wajib ditolak** apabila meminta izin sensitif seperti **Baca & Kirim SMS**, **Daftar Kontak**, atau **Lokasi Presisi di Latar Belakang**, karena izin tersebut lazim disalahgunakan *spyware* untuk menyadap SMS OTP.

Padukan disiplin izin aplikasi tersebut dengan **Browser Hygiene** (Alqahtani, 2022): perbarui peramban secara berkala, hindari memasang ekstensi pihak ketiga tidak resmi yang dapat membaca sesi login **SIMAK / E-Learning**, serta periksa dan keluarkan (*logout*) riwayat sesi aktif di perangkat umum.

### Daftar Periksa Audit Privasi 5 Menit (Coping Appraisal)
Mengacu pada kerangka *Protection Motivation Theory* khususnya penguatan *Coping Appraisal* (kemampuan bertindak praktis pengguna; Wong et al., 2022; Ardhiyasa & Syamsuar, 2025), lakukan empat langkah audit mandiri dalam 5 menit ini:
1. **Kunci Visibilitas & Matikan Geotag Otomatis:** Ubah visibilitas akun media sosial pribadi dari publik ke terbatas dan tunda unggahan lokasi hingga Anda meninggalkan tempat tersebut (*delayed posting*).
2. **Bersihkan Dokumen Identitas:** Hapus unggahan lama yang memperlihatkan foto KTM, KTP, nomor NIM/barcode utuh, atau kode QR tiket perjalanan.
3. **Audit Izin Ponsel:** Buka menu *Manajer Izin* di ponsel dan ubah izin lokasi aplikasi menjadi *"Hanya saat aplikasi digunakan"* serta cabut akses SMS/Kontak dari aplikasi non-komunikasi.
4. **Kenali Jalur Pelaporan:** Gunakan fitur pelaporan penyalahgunaan identitas di tiap platform, dan segera koordinasikan dengan **Helpdesk**, **Admin Fakultas (FST)**, atau **PUSTIPD UIN Raden Fatah Palembang** bila kebocoran menyangkut kredensial kampus.

### Daftar Referensi (APA 7)
- Alqahtani, H. (2022). Cybersecurity awareness based on software and E-mail security with statistical analysis. *Applied Sciences*, 12(5), 2589.
- Ardhiyasa, Y., & Syamsuar, D. (2025). Evaluating information security awareness and coping appraisal among university students. *Proceedings of the IEEE International Conference on Electrical Engineering, Computer Science and Informatics (EECSI)*.
- Armas, R., & Taherdoost, H. (2025). Mobile application permission risks and personal data protection practices. *Information*, 16(5), 336.
- Haque, A. B., Bhuiyan, M., & Islam, A. K. M. N. (2023). Optimism bias and privacy disclosure behavior on social networking sites among young adults. *Proceedings of the IEEE International Conference on Emerging Technologies and Networks (ETNCC)*.
- Kurniawan, Y., Santoso, H. B., & Putra, P. O. H. (2023). Personal data protection awareness and digital footprint risks among Indonesian higher education students. *Sustainability*, 15(4).
- Mouncey, H., & Ciobotaru, A. (2025). Social engineering vectors targeting university students in digital ecosystems. *Journal of Economic Criminology*, 7.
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
                'judul_skenario' => 'Risiko Kata Sandi Bawaan (Default) & Daur Ulang Sandi SIMAK',
                'tipe_tampilan' => 'uji_sandi',
                'pengirim_tiruan' => 'Konsol Keamanan Akun SIMAK & Silayar',
                'url_tiruan' => 'https://simak.radenfatah.ac.id/pengaturan-sandi',
                'narasi_kasus' => 'Sejak semester awal, Anda belum pernah mengganti kata sandi bawaan (default) akun SIMAK dan Silayar yang masih berpola NIM + tanggal lahir, serta memakai variasi sandi yang sama ("rafly2005") untuk akun E-Learning dan gim daring agar mudah diingat. Manakah tindakan pengelolaan kata sandi yang paling aman?',
                'catatan_indikator' => 'Indikator kunci: (1) Mempertahankan kata sandi bawaan (default) atau pola NIM + tanggal lahir membuka celah penyalahgunaan akun SIMAK/Silayar oleh rekan maupun pihak luar; (2) Daur ulang sandi lintas layanan memicu credential stuffing; (3) Segera ganti sandi default dengan passphrase unik >= 12 karakter, dan laporkan ke Admin SIMAK atau PUSTIPD UIN Raden Fatah Palembang bila terjadi akses tidak sah.',
                'urutan' => 1,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Tetap memakai sandi bawaan atau hanya menambahkan tanda "!" di akhir ("Rafly2005!") untuk SIMAK, E-Learning, dan akun gim agar seragam.',
                        'adalah_benar' => false,
                        'bobot_skor' => 15,
                        'penjelasan_umpan_balik' => 'Kurang tepat. Modifikasi 1–2 karakter pada sandi lama yang didaur ulang tetap mudah ditebak algoritma mutasi credential stuffing apabila salah satu situs eksternal mengalami kebocoran data.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Mengganti sandi menjadi NIM lengkap "24021450028" khusus untuk SIMAK dan Silayar saja.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! NIM adalah data terbuka di daftar hadir kelas sehingga rekan maupun pihak asing dapat langsung masuk dan mengubah KRS atau data akademik Anda.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Segera mengganti sandi default dengan passphrase unik khusus SIMAK minimal 12 karakter (misal: "SungaiMusi!74#Kampus") dan menyimpannya di Password Manager.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Tepat sekali! Mengganti kata sandi bawaan dengan passphrase panjang yang unik menutup celah tebakan rekan sekaligus menghentikan efek domino credential stuffing.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Membuat sandi baru lalu membagikannya ke grup obrolan kelas supaya teman bisa membantu mengisi KRS di SIMAK.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Tidak aman. Membagikan kredensial SIMAK di ruang obrolan melanggar prinsip kerahasiaan akun dan berisiko disalahgunakan kapan saja.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $sandi->id,
                'kode_skenario' => 'SIM-02',
                'judul_skenario' => 'Pengaturan MFA/2FA & Permintaan Kode OTP Sinkronisasi SIMAK',
                'tipe_tampilan' => 'uji_sandi',
                'pengirim_tiruan' => 'Pesan Masuk Mengaku Petugas Teknis Kampus',
                'url_tiruan' => 'https://sso.radenfatah.ac.id/keamanan-2fa',
                'narasi_kasus' => 'Tiba-tiba ponsel Anda menerima kode OTP 6 digit saat Anda sedang tidak membuka akun. Satu menit kemudian, seseorang menghubungi Anda mengaku petugas teknis dan meminta kode 6 digit tersebut dengan alasan "sinkronisasi pemeliharaan akun SIMAK dan E-Learning". Apa keputusan Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Munculnya OTP tanpa aktivitas login Anda menandakan kata sandi utama sudah diketahui pihak lain; (2) Petugas Helpdesk, Admin SIMAK, Admin Fakultas (FST), maupun PUSTIPD tidak pernah meminta kode OTP mahasiswa; (3) Tolak permintaan, ganti sandi, aktifkan MFA Authenticator, dan laporkan ke saluran resmi PUSTIPD/Helpdesk.',
                'urutan' => 2,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Segera menyebutkan kode OTP 6 digit tersebut agar proses sinkronisasi akun SIMAK tidak terhambat.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sangat berbahaya! Menyerahkan kode OTP berarti mengizinkan pelaku melewati benteng MFA/2FA dan mengambil alih akun Anda sepenuhnya.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menolak memberikan OTP, menutup komunikasi, segera mengganti kata sandi akun, memastikan MFA Authenticator aktif, dan melapor ke Helpdesk/PUSTIPD.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Keputusan sangat tepat! OTP mendadak adalah peringatan dini bahwa sandi utama Anda bocor. Menolak memberikan OTP, mengganti sandi, dan melapor ke Helpdesk/PUSTIPD memutus serangan secara tuntas.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Menonaktifkan fitur 2FA di pengaturan akun karena merasa terganggu oleh jeda waktu dan notifikasi OTP.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Salah langkah. Mematikan 2FA justru meruntuhkan lapisan pertahanan kedua yang baru saja menyelamatkan akun Anda dari pembobolan.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengirimkan tangkapan layar kode OTP tersebut kepada penelepon untuk memastikan apakah pesannya asli.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Tangkapan layar tetap memperlihatkan 6 digit kode OTP aktif yang langsung dapat dimasukkan pelaku dalam hitungan detik.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'kode_skenario' => 'SIM-03',
                'judul_skenario' => 'Pesan WhatsApp Pengumuman Beasiswa Berlampir Berkas .APK',
                'tipe_tampilan' => 'pesan_chat',
                'pengirim_tiruan' => '+62 813-9900-4412 (Admin Beasiswa Kampus)',
                'url_tiruan' => 'Lampiran: Daftar_Penerima_Beasiswa_UINRF_2026.apk (4.8 MB)',
                'narasi_kasus' => 'Anda menerima pesan terusan di WhatsApp dari nomor pribadi tidak dikenal berfoto logo kampus: "Selamat! NIM Anda terdaftar dalam kuota pencairan Bantuan Beasiswa Semester Ini. Batas konfirmasi pukul 15.00 WIB hari ini agar dana tidak hangus. Buka daftar penerima & cetak bukti melalui berkas Daftar_Penerima_Beasiswa_UINRF_2026.apk terlampir." Bagaimana respons Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Nomor pribadi tidak dikenal mencatut otoritas kampus disertai tekanan urgensi & kelangkaan (batas pukul 15.00 WIB); (2) Ekstensi .apk adalah paket instalasi aplikasi Android berbahaya (malware penyadap SMS OTP), bukan dokumen resmi (.pdf); (3) Lakukan verifikasi lintas kanal ke Admin Fakultas (FST), bagian Kemahasiswaan resmi, atau Helpdesk/PUSTIPD.',
                'urutan' => 3,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Mengunduh dan menginstal berkas .apk tersebut segera agar kuota beasiswa tidak hangus sebelum pukul 15.00 WIB.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Menginstal berkas .apk dari pesan instan dapat menanamkan malware pencuri SMS OTP dan menguras rekening maupun akun digital di ponsel Anda.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Meneruskan pesan beserta berkas .apk tersebut ke grup WhatsApp angkatan supaya teman-teman lain ikut mencobanya.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Berisiko tinggi. Meneruskan berkas .apk tanpa verifikasi memperluas rantai infeksi malware ke rekan satu angkatan.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Menolak mengunduh berkas .apk, memverifikasi pengumuman lewat portal resmi atau Admin Fakultas (FST)/Helpdesk, serta memblokir nomor pengirim.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Tepat sekali! Anda menerapkan protokol Stop–Inspect–Verify: mengenali ekstensi berbahaya .apk, tidak terpancing urgensi palsu, dan memverifikasi ke Admin Fakultas/kanal resmi.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Membalas pesan dengan mengirimkan foto KTM, nomor rekening, dan sandi Silayar untuk pencairan manual.',
                        'adalah_benar' => false,
                        'bobot_skor' => 5,
                        'penjelasan_umpan_balik' => 'Sangat berisiko. Menyerahkan PII, data perbankan, dan kredensial Silayar ke nomor penipu memicu pencurian identitas serta pengambilalihan akun.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $phishing->id,
                'kode_skenario' => 'SIM-04',
                'judul_skenario' => 'Halaman Login SIMAK Palsu Ber-HTTPS pada Domain Tiruan',
                'tipe_tampilan' => 'halaman_login',
                'pengirim_tiruan' => 'Pesan Mendesak: Verifikasi Ulang Akun SIMAK & KRS',
                'url_tiruan' => 'https://simak-radenfatah.xyz/auth/login-mahasiswa',
                'narasi_kasus' => 'Anda mengeklik tautan dari pesan bertajuk "Pemutakhiran Wajib Akun SIMAK" dan diarahkan ke halaman login yang tampak identik dengan portal akademik kampus. Pada bilah alamat peramban terlihat ikon gembok HTTPS dan alamat "https://simak-radenfatah.xyz/auth/login-mahasiswa" yang meminta NIM serta kata sandi SIMAK. Apa tindakan Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Domain utama "simak-radenfatah.xyz" menggunakan ekstensi domain murah (.xyz) di luar domain resmi institusi (*.radenfatah.ac.id); (2) Ikon gembok HTTPS hanya mengenkripsi jalur ke server pelaku dan bukan bukti situs resmi; (3) Tutup halaman, akses SIMAK secara mandiri, dan laporkan tautan palsu ke Admin SIMAK atau PUSTIPD UIN Raden Fatah Palembang.',
                'urutan' => 4,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Langsung memasukkan NIM dan kata sandi SIMAK karena sudah terdapat ikon gembok HTTPS dan desainnya persis portal kampus.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Keliru! Rasa aman semu akibat ikon gembok HTTPS sangat berbahaya—begitu Anda menekan tombol login, NIM dan kata sandi SIMAK langsung terekam di server penyerang.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menutup tab situs tiruan tanpa mengisi data apa pun, mengetik alamat resmi SIMAK (*.radenfatah.ac.id) secara mandiri, dan melaporkan URL palsu tersebut ke Admin SIMAK/PUSTIPD.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Luar biasa! Anda membedah domain utama (.xyz vs .radenfatah.ac.id), tidak terkecoh mitos HTTPS, serta melindungi sivitas lain dengan melaporkannya ke Admin SIMAK/PUSTIPD.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mencoba masuk menggunakan email Gmail utama dan kata sandi pribadi terlebih dahulu pada formulir tersebut.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sama berbahayanya! Memasukkan kredensial akun email utama pada situs phishing justru menyerahkan kunci pemulihan seluruh akun digital Anda kepada pelaku.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Memasukkan NIM asli beserta kata sandi E-Learning atau Silayar untuk mengetes apakah formulir tersebut terhubung ke kampus.',
                        'adalah_benar' => false,
                        'bobot_skor' => 15,
                        'penjelasan_umpan_balik' => 'Tidak aman. Situs phishing tetap merekam setiap masukan yang diketikkan sehingga kredensial E-Learning atau Silayar Anda ikut bocor.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'kode_skenario' => 'SIM-05',
                'judul_skenario' => 'Oversharing Foto KTM & Lokasi Kos Real-Time di Media Sosial Publik',
                'tipe_tampilan' => 'privasi_akun',
                'pengirim_tiruan' => 'Antarmuka Unggah Cerita Publik (@mahasiswa_si_uinrf)',
                'url_tiruan' => 'https://sosmed.id/unggah-cerita-publik',
                'narasi_kasus' => 'Untuk merayakan kelulusan seleksi kepanitiaan fakultas, Anda hendak mengunggah foto Kartu Tanda Mahasiswa (KTM) beserta lembar KRS SIMAK yang memperlihatkan nama lengkap, NIM, kode batang, serta menandai titik lokasi alamat kos secara real-time pada akun media sosial berstatus Publik. Keputusan mana yang paling melindungi privasi digital Anda?',
                'catatan_indikator' => 'Indikator kunci: (1) Foto KTM dan KRS SIMAK memuat PII yang dapat dipanen pelaku untuk menyusun serangan spear phishing atau pencurian identitas; (2) Geotagging lokasi tempat tinggal secara real-time di akun publik mengancam keamanan fisik dan memicu doxing.',
                'urutan' => 5,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Mengunggah foto KTM dan KRS utuh beserta tag lokasi kos secara publik karena merasa data mahasiswa tidak bernilai bagi peretas.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Sangat berisiko! Ini adalah jebakan bias optimisme. Kombinasi NIM, nama lengkap, barcode KTM, dan alamat kos sangat bernilai bagi pelaku spear phishing maupun penipuan identitas.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menutup foto wajah saja dengan stiker, namun membiarkan NIM, barcode KTM, dan titik lokasi kos real-time tetap tayang publik.',
                        'adalah_benar' => false,
                        'bobot_skor' => 20,
                        'penjelasan_umpan_balik' => 'Belum aman. NIM, nama lengkap, kode identifikasi, dan koordinat tempat tinggal tetap terekspos dan mudah disalahgunakan.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Tidak mengunggah foto dokumen identitas (KTM/KTP/KRS), mematikan geotag lokasi kos real-time, serta membatasi visibilitas akun.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Sangat tepat! Anda mematahkan bias optimisme dengan menjaga kerahasiaan PII akademik dan membatasi jejak lokasi fisik di ruang publik.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Tetap mengunggahnya ke publik sekarang lalu berencana menghapusnya keesokan hari.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Tidak efektif. Unggahan publik dapat ditangkap layar atau dipanen bot pengumpul data hanya dalam hitungan detik setelah dipublikasikan.',
                    ],
                ],
            ],
            [
                'kategori_ancaman_id' => $privasi->id,
                'kode_skenario' => 'SIM-06',
                'judul_skenario' => 'Audit Izin Akses Aplikasi Berlebihan (Least Privilege)',
                'tipe_tampilan' => 'privasi_akun',
                'pengirim_tiruan' => 'Dialog Izin Sistem Ponsel — "GlowFilter Cam Pro"',
                'url_tiruan' => 'permission://android.os/glowfilter-cam-pro',
                'narasi_kasus' => 'Anda memasang aplikasi edit foto profil bernama "GlowFilter Cam Pro". Saat dibuka pertama kali, aplikasi mewajibkan empat izin sekaligus: (1) Galeri Foto, (2) Daftar Kontak Telepon, (3) Baca & Kirim SMS, serta (4) Lokasi Presisi di Latar Belakang. Apa tindakan paling tepat sesuai prinsip Least Privilege?',
                'catatan_indikator' => 'Indikator kunci: (1) Prinsip Least Privilege mewajibkan pemberian izin hanya yang relevan dengan fungsi inti aplikasi (edit foto hanya memerlukan akses media terpilih); (2) Permintaan izin Baca SMS dan Daftar Kontak pada aplikasi utilitas/filter foto berisiko menyadap kode OTP serta memanen data relasi.',
                'urutan' => 6,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Menekan "Izinkan Semua" agar fitur filter foto segera terbuka tanpa hambatan.',
                        'adalah_benar' => false,
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Berbahaya! Memberikan izin Baca SMS dan Kontak memungkinkan aplikasi membaca pesan OTP rahasia serta mengunggah buku telepon Anda ke server pihak ketiga.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Menolak seluruh izin yang tidak relevan (SMS, Kontak, Lokasi latar belakang), dan mencopot aplikasi bila tetap memaksa meminta akses sensitif tersebut.',
                        'adalah_benar' => true,
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Keputusan cerdas! Anda menerapkan prinsip Least Privilege secara tegas untuk melindungi privasi kontak, lokasi, dan kerahasiaan SMS OTP.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Mengizinkan akses Kontak dan SMS sementara waktu selama mengedit foto, lalu berharap aplikasi tidak menyalahgunakannya.',
                        'adalah_benar' => false,
                        'bobot_skor' => 10,
                        'penjelasan_umpan_balik' => 'Kurang tepat. Eksfiltrasi daftar kontak dan riwayat SMS terjadi secara otomatis di latar belakang dalam hitungan detik begitu izin disetujui.',
                    ],
                    [
                        'label_opsi' => 'D',
                        'teks_tindakan' => 'Mengizinkan Daftar Kontak dan Lokasi Latar Belakang, asalkan menolak izin Baca SMS saja.',
                        'adalah_benar' => false,
                        'bobot_skor' => 25,
                        'penjelasan_umpan_balik' => 'Masih berisiko. Daftar kontak teman maupun pelacakan lokasi terus-menerus sama sekali tidak relevan bagi fungsi pengeditan foto.',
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
                'teks_pertanyaan' => 'Saya memahami bahwa mempertahankan kata sandi bawaan (default) atau memakai sandi yang sama antara akun akademik (SIMAK/E-Learning/Silayar) dan media sosial meningkatkan risiko pengambilalihan akun.',
                'urutan' => 1,
            ],
            [
                'kode_butir' => 'K2',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya mengetahui bahwa Multi-Factor Authentication (MFA/2FA) dan kode OTP berfungsi sebagai benteng pengaman kedua meskipun kata sandi utama diketahui pihak lain.',
                'urutan' => 2,
            ],
            [
                'kode_butir' => 'K3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya memahami bahwa keberadaan ikon gembok HTTPS pada bilah alamat peramban tidak menjamin suatu halaman login merupakan situs resmi SIMAK kampus.',
                'urutan' => 3,
            ],
            [
                'kode_butir' => 'K4',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya mengetahui bahwa berkas lampiran berekstensi .apk yang dikirim melalui pesan instan berpotensi memasang malware penyadap data dan SMS OTP.',
                'urutan' => 4,
            ],
            [
                'kode_butir' => 'K5',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'knowledge',
                'teks_pertanyaan' => 'Saya memahami risiko spear phishing dan penyalahgunaan identitas apabila mengunggah dokumen pribadi seperti KTM/KRS serta menyetujui izin akses aplikasi berlebihan di ponsel.',
                'urutan' => 5,
            ],

            // Dimensi Attitude (A1 - A5; A5 memiliki kategori_ancaman_id = NULL sesuai PRD)
            [
                'kode_butir' => 'A1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Menurut saya, mengganti kata sandi bawaan dan membuat passphrase unik minimal 12 karakter untuk akun SIMAK/Silayar sangat penting meskipun terasa kurang praktis.',
                'urutan' => 6,
            ],
            [
                'kode_butir' => 'A2',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Saya merasa perlu bersikap kritis (tabayyun) dan memverifikasi ke Helpdesk/Admin Fakultas sebelum mempercayai pesan pengumuman beasiswa dari nomor tidak resmi.',
                'urutan' => 7,
            ],
            [
                'kode_butir' => 'A3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Menurut saya, memeriksa ketepatan domain utama (*.radenfatah.ac.id) sebelum mengetikkan NIM dan kata sandi adalah kebiasaan wajib setiap mahasiswa.',
                'urutan' => 8,
            ],
            [
                'kode_butir' => 'A4',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Saya meyakini bahwa menjaga kerahasiaan data identitas mahasiswa dan lokasi waktu nyata di media sosial jauh lebih penting daripada mengikuti tren unggahan publik.',
                'urutan' => 9,
            ],
            [
                'kode_butir' => 'A5',
                'kategori_ancaman_id' => null,
                'dimensi' => 'attitude',
                'teks_pertanyaan' => 'Menurut saya, keamanan informasi di lingkungan kampus bukan hanya tugas PUSTIPD atau Admin SIMAK, melainkan tanggung jawab aktif setiap mahasiswa.',
                'urutan' => 10,
            ],

            // Dimensi Behavior (B1 - B5)
            [
                'kode_butir' => 'B1',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya segera mengganti kata sandi bawaan (default) akun kampus dan memakai kata sandi yang berbeda antara SIMAK/E-Learning dengan akun media sosial atau layanan lain.',
                'urutan' => 11,
            ],
            [
                'kode_butir' => 'B2',
                'kategori_ancaman_id' => $sandi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya mengaktifkan fitur MFA/2FA pada akun penting dan tidak pernah membagikan kode OTP kepada siapa pun termasuk yang mengaku petugas teknis.',
                'urutan' => 12,
            ],
            [
                'kode_butir' => 'B3',
                'kategori_ancaman_id' => $phishing->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya selalu memeriksa struktur domain utama situs web sebelum login dan menolak mengunduh berkas mencurigakan (seperti .apk) di pesan obrolan.',
                'urutan' => 13,
            ],
            [
                'kode_butir' => 'B4',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya membatasi privasi akun media sosial serta menghindari pengunggahan foto dokumen identitas (KTM/KTP/KRS) maupun lokasi tempat tinggal secara real-time.',
                'urutan' => 14,
            ],
            [
                'kode_butir' => 'B5',
                'kategori_ancaman_id' => $privasi->id,
                'dimensi' => 'behavior',
                'teks_pertanyaan' => 'Saya meninjau izin akses aplikasi (seperti akses kontak, SMS, dan lokasi) pada ponsel dan menolak izin yang tidak relevan dengan fungsi aplikasi.',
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
