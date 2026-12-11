# SecurLab v2.0 — Edukasi & Simulasi Kesadaran Keamanan Informasi 2D

**SecurLab** adalah aplikasi web edukasi *micro-learning* berbasis referensi ilmiah dan arena simulasi keputusan interaktif 2D bergaya **Night City Clean HUD (Cyberpunk 2077)** untuk mengukur serta meningkatkan kesadaran keamanan informasi mahasiswa melalui instrumen **KAB (*Knowledge, Attitude, Behavior*)**, analisis ***Knowing–Doing Gap***, dan evaluasi kelayakan **SUS (*System Usability Scale*)**.

Dikembangkan sebagai proyek mata kuliah **Pemrograman Web Lanjutan (PWL)** dan instrumen riset pada **Program Studi Sistem Informasi, Fakultas Sains dan Teknologi, UIN Raden Fatah Palembang**.

---

## Tim Pengembang

| Nama Lengkap | NIM | GitHub | Fokus Pengembangan |
| :--- | :--- | :--- | :--- |
| **Lulu Faza** | `24021450006` | `@zaza` | Sistem Desain Night City Clean HUD, Alur KAB/SUS, & Kurikulum Modul Berbasis Riset |
| **M. Ilham Alfarizi** | `24021450022` | `@muhammadilham06` | Validasi Identitas & Profil Akun (UC-03), Katalog Modul, & Komponen Interaktif Sandbox 2D |
| **Rafly Ahmad** | `24021450028` | `@Afly07` | Arsitektur Basis Data 9 Tabel 3NF, Panel Admin, Analitik Riset, Ekspor Anonim CSV/PDF, & QA |

---

## Fitur Utama SecurLab v2.0

### 1. Alur Terpandu 5 Tahap Mahasiswa (Sekuensial)
1. **Tahap 01 — Pre-Test KAB (`/mahasiswa/kab/pre_test`):** Pemetaan awal 15 butir skala Likert 1–5 menggunakan *Segmented Likert Chips* dan *Sticky Completion Dock*.
2. **Tahap 02 — Modul Pembelajaran Berbasis Riset (`/mahasiswa/modul`):** 3 modul *micro-learning* berbasis literatur ilmiah 2022–2026 (APA 7) pada konteks kampus (**SIMAK, E-Learning, Silayar, & Helpdesk/PUSTIPD**), dilengkapi *Filter Tab Instan*, *Sticky Reading Progress Bar*, *Auto-TOC + Scroll-Spy*, serta *Micro-Check Interaktif*.
3. **Tahap 03 — Arena Simulasi 2D Interaktif (`/mahasiswa/simulasi`):** 6 skenario *sandbox* (`SIM-01` s.d. `SIM-06`) dengan **URL & Sender Inspector**, **Real-Time Crack-Time & Pattern Analyzer**, **Privacy Exposure Simulator**, serta kunci transaksional **1x percobaan per skenario** (`DB::transaction` + `lockForUpdate` → HTTP `409 Conflict`).
4. **Tahap 04 — Post-Test KAB (`/mahasiswa/kab/post_test`):** Terbuka otomatis setelah seluruh `6/6` skenario simulasi tuntas untuk mengukur peningkatan kesadaran pasca-intervensi.
5. **Tahap 05 — Evaluasi SUS & Rapor Akhir (`/mahasiswa/evaluasi-sus`):** Pengukuran 10 butir baku *System Usability Scale* (Brooke) beserta rapor akhir perbandingan Pre vs Post dan *Knowing–Doing Gap*.

### 2. Manajemen Profil & Keamanan Sesi (UC-03)
- Registrasi mendukung email aktif umum (Gmail / email institusi) dengan validasi ketat pola NIM (`9–12` digit angka) dan persetujuan etik (*informed consent*).
- Halaman **Profil Saya (`/profil`)** untuk memperbarui identitas akun dan mengganti kata sandi (dengan proteksi *read-only* pada atribut `nim` dan `peran`).

### 3. Control Center Administrator & Ekspor Penelitian Anonim
- **Dasbor Analitik (`/admin/dasbor`):** Telemetri partisipan, tingkat ketuntasan 5 tahap, rata-rata skor simulasi per skenario, dan distribusi kelayakan SUS.
- **5 Modul CRUD Master:** Kategori Ancaman, Modul Edukasi, Skenario Simulasi (beserta 3–4 opsi jawaban dinamis), Pertanyaan KAB, dan Data Mahasiswa.
- **Laporan & Ekspor Anonim (`/admin/laporan`):** Kalkulasi dinamis indeks dimensi KAB, *Knowing–Doing Gap*, serta unduhan **CSV (UTF-8 BOM)** dan **PDF-1.4 Landscape** dengan anonimisasi kode responden otomatis (`R01`, `R02`, ..., `Rn`).

---

## Arsitektur Basis Data (9 Tabel Bentuk Normal Ketiga / 3NF)

1. `users` — Akun administrator & partisipan mahasiswa (`nama`, `email`, `password`, `peran`, `nim`, `angkatan`, `jenis_kelamin`, `persetujuan_etik`).
2. `kategori_ancaman` — 3 pilar ancaman (`SANDI`, `PHISHING`, `PRIVASI`).
3. `modul_edukasi` — Materi *micro-learning* Markdown berelasi `RESTRICT` ke `kategori_ancaman`.
4. `skenario_simulasi` — Definisi kasus & tipe antarmuka 2D (`pesan_chat`, `halaman_login`, `uji_sandi`, `privasi_akun`) tanpa kolom JSON.
5. `opsi_simulasi` — Pilihan keputusan `[A]–[D]`, bobot skor `0–100`, dan umpan balik edukatif.
6. `riwayat_simulasi` — Rekaman 1x keputusan mahasiswa (bebas redundansi tanpa `skenario_simulasi_id`, indeks unik `U2`).
7. `pertanyaan_kab` — Instrumen 15 butir `knowledge`, `attitude` (`A5` bernilai `kategori_ancaman_id = NULL`), dan `behavior`.
8. `jawaban_kab` — Jawaban skala Likert 1–5 pada `pre_test` & `post_test` (indeks unik komposit `U1`).
9. `evaluasi_sus` — Jawaban `p1`–`p10` relasi `1:1` tanpa kolom skor turunan (dihitung dinamis melalui Eloquent Accessor `skor_sus` & `kategori_kelayakan`).

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP `^8.3` (beserta ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`)
- Composer `^2.x`
- Node.js `^20+` & NPM
- MySQL 8.0+ / MariaDB 10.6+ (atau SQLite untuk pengujian cepat)

### Langkah Instalasi (MySQL — Direkomendasikan)
1. Clone repositori dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/Afly07/SecurLab.git
   cd SecurLab
   ```
2. Pasang dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```
3. Salin konfigurasi `.env` dan buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat basis data kosong bernama `securlab` di MySQL/MariaDB, pastikan konfigurasi `.env` sesuai (`DB_CONNECTION=mysql`, `DB_DATABASE=securlab`), lalu jalankan migrasi beserta *seeder* data awal:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Kompilasi aset antarmuka Vite (Tailwind CSS v4 & Vanilla JS) dan jalankan server:
   ```bash
   npm run build
   php artisan serve
   ```
   *(Catatan Windows PowerShell: gunakan `npm.cmd install` dan `npm.cmd run build` bila kebijakan eksekusi skrip `.ps1` dibatasi).*

### Alternatif Instalasi Cepat (SQLite)
Ubah `DB_CONNECTION=sqlite` pada `.env` (beri tanda `#` pada `DB_HOST` s.d. `DB_PASSWORD`), buat berkas `database/database.sqlite`, lalu jalankan `php artisan migrate:fresh --seed`.

---

## Akun Demo Bawaan (`DatabaseSeeder`)

| Peran | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@radenfatah.ac.id` | `password123` | Akses penuh Control Center, 5 CRUD Master, & Ekspor Laporan |
| **Mahasiswa** | `rafly.24021450028@radenfatah.ac.id` | `password123` | NIM `24021450028` (Angkatan `2024`) — siap uji alur 5 tahap |

---

## Pengujian Otomatis (PHPUnit)

Jalankan seluruh *automated feature test* (menggunakan SQLite *in-memory* tanpa mengganggu data MySQL lokal):

```bash
php artisan test
```

Suite pengujian memverifikasi validasi email aktif & regex NIM 9–12 digit, fitur UC-03 kelola profil & ganti sandi, pemisahan RBAC HTTP 403, penguncian sekuensial 5 tahap, *guard* transaksional 1x percobaan simulasi (HTTP 409), kalkulasi dinamis indeks KAB & Accessor SUS, ketiadaan istilah warisan di *seeder*, serta anonimisasi penuh (`R01..Rn`) pada ekspor CSV & PDF.
