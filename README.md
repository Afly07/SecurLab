# SecurLab v3.0 — Edukasi & Simulasi Kesadaran Keamanan Informasi 2D

**SecurLab v3.0** adalah aplikasi web edukasi *micro-learning* berbasis literatur ilmiah dan arena simulasi keputusan interaktif 2D bergaya **Night City Clean HUD (Cyberpunk 2077)** yang disinkronkan 100% dengan **Proposal Penelitian FINAL-v5** pada **Program Studi Sistem Informasi, Fakultas Sains dan Teknologi, UIN Raden Fatah Palembang**.

Sistem ini dirancang untuk mengukur dan meningkatkan kesadaran keamanan informasi mahasiswa melalui:
1. **Instrumen KAB (*Knowledge, Attitude, Behavior*) Skala Seragam 0–100%:** Tes objektif Benar/Salah (`K1–K5`), skala Likert dengan butir *reverse-coded* (`A1, A5, B2`) yang dipetakan ke *Focus Area* **HAIS-Q**, serta pengukuran **Post-Test Retensi (1–2 minggu pasca-sesi)**.
2. **Analisis *Knowing–Doing Gap*:** Perbandingan langsung skala `0–100%` antara klaim perilaku awal (*Behavior Pre-Test*) dan ketepatan tindakan aktual pada 6 skenario Arena Simulasi 2D.
3. **Evaluasi Kelayakan *System Usability Scale* (SUS):** Pengukuran tingkat kegunaan sistem secara dinamis menggunakan rumus standar Brooke (`0–100`).

---

## Tim Pengembang (Proyek UAS PWL & Riset Prodi SI)

| Nama Lengkap | NIM | GitHub | Fokus Pengembangan |
| :--- | :--- | :--- | :--- |
| **Lulu Faza** | `24021450006` | `@zaza` | Sistem Desain Night City Clean HUD, Instrumen KAB Objektif/Retensi, & Kurikulum Modul Riset |
| **M. Ilham Alfarizi** | `24021450022` | `@muhammadilham06` | Validasi Identitas & Variabel Kontrol, Profil Akun (UC-03), & Ethical Sandbox 2D Interaktif |
| **Rafly Ahmad** | `24021450028` | `@Afly07` | Arsitektur 9 Tabel 3NF, Tata Kelola UU PDP Laporan Anonim, Keamanan OWASP, & QA PHPUnit |

---

## Rumus Normalisasi Riset Seragam (0–100%)

Seluruh dimensi pengukuran dinormalisasi ke rentang `0,00% – 100,00%` di `App\Services\KalkulatorRisetService`:

- **Indeks *Knowledge* Objektif (`K1–K5`, Benar/Salah):**
  $$\text{Indeks } K = \left( \frac{\text{Jumlah Jawaban Benar}}{\text{Jumlah Butir } K} \right) \times 100$$
- **Indeks *Attitude* & *Behavior* (`A1–A5`, `B1–B5`, Likert 1–5 + *Reverse-Coding*):**
  Untuk butir *reverse-coded* (`A1`, `A5`, `B2`), skor efektif dihitung sebagai $6 - \text{nilai}$. Selanjutnya dinormalisasi dengan rumus *min–max*:
  $$\text{Indeks } A \text{ atau } B = \left( \frac{\sum \text{Skor Efektif} - N_{\text{butir}}}{N_{\text{butir}} \times 4} \right) \times 100$$
- **Selisih Komparasi (*Knowing–Doing Gap*):**
  $$\text{Gap} = \text{Indeks Behavior Pre-Test} - \text{Rata-rata Skor Simulasi 2D}$$

---

## Arsitektur Basis Data (9 Tabel Bentuk Normal Ketiga / 3NF)

1. `users` — Akun admin & mahasiswa beserta variabel kontrol riset (`pernah_prasurvei`, `sudah_mk_keamanan`) dan stempel `persetujuan_etik`.
2. `kategori_ancaman` — 3 pilar ancaman (`SANDI`, `PHISHING`, `PRIVASI`).
3. `modul_edukasi` — 3 modul *micro-learning* berbasis **NIST SP 800-63B**, korpus jurnal 2022–2026 (APA 7), konteks **SIMAK/E-Learning/Silayar/PUSTIPD**, serta integrasi nilai **Tabayyun & Amanah**.
4. `skenario_simulasi` — 6 skenario *sandbox* 2D (`SIM-01` s.d. `SIM-06`) tanpa kolom JSON.
5. `opsi_simulasi` — Pilihan tindakan `[A]–[D]`, bobot skor `0–100`, dan penjelasan umpan balik.
6. `riwayat_simulasi` — Rekaman keputusan 1x percobaan (bebas redundansi 3NF tanpa `skenario_simulasi_id`, indeks unik `U2`).
7. `pertanyaan_kab` — 15 butir instrumen (`tipe_jawaban`: `objektif_bs` / `likert_5`, `kunci_benar`, `skor_terbalik`, `area_fokus_haisq`).
8. `jawaban_kab` — Jawaban tahap `pre_test`, `post_test`, dan `retensi` (indeks unik komposit `U1`).
9. `evaluasi_sus` — Jawaban `p1`–`p10` relasi `1:1` tanpa kolom skor turunan (Accessor `skor_sus` & `kategori_kelayakan`).

---

## Tata Kelola Privasi UU PDP No. 27/2022 & Daftar Periksa Keamanan OWASP

### Kepatuhan UU Pelindungan Data Pribadi (UU No. 27 Tahun 2022)
- **Informed Consent Eksplisit:** Wajib disetujui sebelum pembuatan akun partisipan.
- **Pseudonimisasi Ketat (`R01..Rn`):** Halaman `/admin/laporan`, unduhan **CSV**, dan dokumen **PDF-1.4** murni menampilkan kode responden anonim (`R01..Rn`), demografi angkatan/gender, variabel kontrol, serta skor analitik tanpa mengekspos nama, NIM, atau email individu.

### Kontrol Keamanan Dasar OWASP & Ethical Sandbox
1. **Broken Access Control (A01):** Pemisahan ketat middleware RBAC (`CekPeran` → HTTP `403 Forbidden`), penguncian tahapan sekuensial (`CekTahapMahasiswa`), serta proteksi *read-only* atribut `nim` dan `peran` pada `ProfilController`.
2. **Cryptographic Failures (A02):** Kata sandi di-*hash* menggunakan **Bcrypt** (`Hash::make` & cast `hashed`); tidak ada penyimpanan kata sandi teks polos.
3. **Injection & Cross-Site Scripting (A03):** Seluruh kueri menggunakan *parameter binding* Eloquent ORM, *escaping* otomatis Blade `{{ }}`, serta sanitasi ketat Markdown modul (`html_input => 'strip'`, `allow_unsafe_links => false`).
4. **Insecure Design & Ethical Sandbox (A04):** Input penguji kata sandi pada `SIM-01` bersifat **100% *client-side* tanpa atribut `name` HTML** disertai peringatan merah larangan mengetik sandi asli; `SIM-03` murni *mockup* visual tanpa berkas `.apk`; `SIM-04` memakai teks URL fiktif non-aktif tanpa logo resmi kampus.
5. **Identification & Authentication Failures (A07):** Regenerasi ID sesi saat login (`session()->regenerate()`) untuk mencegah *Session Fixation*, invalidasi token saat logout, dan *Rate Limiting* `throttle:masuk` (**8 percobaan/menit** per `email|IP`).
6. **Race Condition & Data Integrity (A08):** Guard transaksional `DB::transaction()` + *pessimistic row locking* `lockForUpdate()` pada `SimulasiController@store` yang menolak pengiriman ganda dengan **HTTP `409 Conflict`**, diperkuat perlindungan CSRF (`@csrf`) di seluruh formulir.

---

## Panduan Instalasi Lokal

```bash
git clone https://github.com/Afly07/SecurLab.git
cd SecurLab
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat basis data MySQL bernama `securlab` (sesuai `.env`), lalu jalankan migrasi, *seeder*, kompilasi Vite, dan server lokal:

```bash
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

*(Pada Windows PowerShell dengan pembatasan `.ps1`, gunakan `npm.cmd install` dan `npm.cmd run build`).*

### Akun Demo Bawaan
- **Administrator:** `admin@radenfatah.ac.id` / `password123`
- **Mahasiswa:** `rafly.24021450028@radenfatah.ac.id` / `password123`

### Menjalankan Pengujian Otomatis (PHPUnit)
```bash
php artisan test
```

---

## Panduan Serah-Terima & Hosting Keberlanjutan (Laboratorium Prodi SI)

Untuk penempatan jangka panjang pada server laboratorium **Program Studi Sistem Informasi FST UIN Raden Fatah Palembang** atau layanan *shared/VPS hosting* kampus:

1. **Konfigurasi Produksi (`.env`):**
   - Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL=https://securlab.radenfatah.ac.id` (atau subdomain laboratorium).
   - Segera ganti kata sandi akun `admin@radenfatah.ac.id` melalui menu **Profil Saya (`/profil`)** setelah instalasi awal.
2. **Optimasi Cache & Aset:**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm run build
   php artisan migrate --force
   php artisan db:seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. **Web Server & Hak Akses Direktori:**
   - Arahkan *Document Root* Nginx/Apache ke direktori `public/`.
   - Pastikan direktori `storage/` dan `bootstrap/cache/` memiliki izin tulis bagi *user* proses PHP-FPM.
4. **Siklus Pengambilan Data Riset Baru & Retensi:**
   - Admin Prodi dapat memperbarui skenario maupun butir KAB melalui panel Control Center tanpa mengubah kode sumber, mengaktifkan undangan **Post-Test Retensi** 1–2 minggu setelah sesi kelas melalui halaman **Laporan Riset**, serta mengunduh data bersih terpseudonimisasi (`R01..Rn`) dalam format CSV dan PDF untuk analisis statistik.
