<?php

namespace Tests\Feature;

use App\Models\EvaluasiSus;
use App\Models\JawabanKab;
use App\Models\KategoriAncaman;
use App\Models\ModulEdukasi;
use App\Models\OpsiSimulasi;
use App\Models\PertanyaanKab;
use App\Models\RiwayatSimulasi;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use App\Services\KalkulatorRisetService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurLabAlurLengkapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pendaftaran_email_aktif_gmail_dan_validasi_ketat_pola_nim(): void
    {
        // (b) Penolakan NIM berhuruf
        $this->post('/daftar', [
            'nama' => 'Mahasiswa Uji',
            'email' => 'uji.huruf@gmail.com',
            'nim' => '2402145ABCD',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
        ])->assertSessionHasErrors(['nim']);

        // (b) Penolakan NIM kurang dari 9 digit
        $this->post('/daftar', [
            'nama' => 'Mahasiswa Uji',
            'email' => 'uji.pendek@gmail.com',
            'nim' => '24021450',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
        ])->assertSessionHasErrors(['nim']);

        // (b) Penolakan NIM lebih dari 12 digit
        $this->post('/daftar', [
            'nama' => 'Mahasiswa Uji',
            'email' => 'uji.panjang@gmail.com',
            'nim' => '2402145002299',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
        ])->assertSessionHasErrors(['nim']);

        // Penolakan tanpa centang persetujuan_etik
        $this->post('/daftar', [
            'nama' => 'Mahasiswa Uji',
            'email' => 'uji.etik@gmail.com',
            'nim' => '24021459999',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['persetujuan_etik']);

        // (a) Registrasi sukses dengan email Gmail + NIM 11 digit
        $berhasil = $this->post('/daftar', [
            'nama' => 'M. Ilham Alfarizi',
            'email' => 'ilham.alfarizi@gmail.com',
            'nim' => '24021450022',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
        ]);

        $berhasil->assertRedirect(route('mahasiswa.dasbor'));
        $this->assertDatabaseHas('users', [
            'email' => 'ilham.alfarizi@gmail.com',
            'peran' => 'mahasiswa',
            'nim' => '24021450022',
        ]);
    }

    public function test_uc03_kelola_profil_nim_peran_readonly_dan_ganti_kata_sandi(): void
    {
        $mahasiswa = User::query()->where('email', 'rafly.24021450028@radenfatah.ac.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        // Halaman profil terbuka untuk Mahasiswa & Admin
        $this->actingAs($mahasiswa)->get(route('profil.edit'))->assertOk()->assertSee('24021450028');
        $this->actingAs($admin)->get(route('profil.edit'))->assertOk()->assertSee('CONTROL CENTER');

        // Pembaruan profil sukses, sementara percobaan injeksi nim & peran diabaikan (read-only)
        $this->actingAs($mahasiswa)
            ->put(route('profil.update'), [
                'nama' => 'Rafly Ahmad Terverifikasi',
                'email' => 'rafly.ahmad@gmail.com',
                'angkatan' => 2025,
                'jenis_kelamin' => 'L',
                'nim' => '99999999999',
                'peran' => 'admin',
            ])
            ->assertRedirect(route('profil.edit'));

        $mahasiswaSegar = $mahasiswa->fresh();
        $this->assertSame('Rafly Ahmad Terverifikasi', $mahasiswaSegar->nama);
        $this->assertSame('rafly.ahmad@gmail.com', $mahasiswaSegar->email);
        $this->assertSame(2025, $mahasiswaSegar->angkatan);
        $this->assertSame('24021450028', $mahasiswaSegar->nim);
        $this->assertSame('mahasiswa', $mahasiswaSegar->peran);

        // Ganti sandi gagal bila sandi_lama salah
        $this->actingAs($mahasiswaSegar)
            ->put(route('profil.sandi'), [
                'sandi_lama' => 'sandi-salah-total',
                'sandi_baru' => 'PassphraseBaru!2026',
                'sandi_baru_confirmation' => 'PassphraseBaru!2026',
            ])
            ->assertSessionHasErrors(['sandi_lama']);

        // Ganti sandi sukses bila sandi_lama benar
        $this->actingAs($mahasiswaSegar)
            ->put(route('profil.sandi'), [
                'sandi_lama' => 'password123',
                'sandi_baru' => 'PassphraseBaru!2026',
                'sandi_baru_confirmation' => 'PassphraseBaru!2026',
            ])
            ->assertRedirect(route('profil.edit'));

        $this->assertTrue(Hash::check('PassphraseBaru!2026', $mahasiswaSegar->fresh()->password));
    }

    public function test_rumus_indeks_kab_dinamis_dan_sinkronisasi_konteks_simak_tanpa_siakad(): void
    {
        // Pastikan nol kemunculan 'SIAKAD' di seluruh konten seeder
        $this->assertSame(0, ModulEdukasi::query()->where('konten_materi', 'like', '%SIAKAD%')->orWhere('judul_modul', 'like', '%SIAKAD%')->count());
        $this->assertSame(0, SkenarioSimulasi::query()->where('narasi_kasus', 'like', '%SIAKAD%')->orWhere('judul_skenario', 'like', '%SIAKAD%')->orWhere('url_tiruan', 'like', '%siakad%')->count());
        $this->assertSame(0, OpsiSimulasi::query()->where('teks_tindakan', 'like', '%SIAKAD%')->orWhere('penjelasan_umpan_balik', 'like', '%SIAKAD%')->count());
        $this->assertSame(0, PertanyaanKab::query()->where('teks_pertanyaan', 'like', '%SIAKAD%')->count());

        // Uji pembagi dinamis KAB (FR-04): tambah butir ke-6 pada dimensi knowledge (maks skor = 6 * 5 = 30)
        $sandi = KategoriAncaman::query()->where('kode_kategori', 'SANDI')->firstOrFail();
        PertanyaanKab::query()->create([
            'kategori_ancaman_id' => $sandi->id,
            'kode_butir' => 'K6',
            'dimensi' => 'knowledge',
            'teks_pertanyaan' => 'Saya memahami pentingnya Password Manager terenkripsi untuk menyimpan kredensial SIMAK.',
            'urutan' => 16,
            'status_aktif' => true,
        ]);

        $mahasiswa = User::factory()->create();
        $semuaSoal = PertanyaanKab::query()->where('status_aktif', true)->get();
        $this->assertCount(16, $semuaSoal);

        foreach ($semuaSoal as $soal) {
            JawabanKab::query()->create([
                'user_id' => $mahasiswa->id,
                'pertanyaan_kab_id' => $soal->id,
                'tahap' => 'pre_test',
                'nilai_likert' => $soal->dimensi === 'knowledge' ? 3 : 5,
                'waktu_isi' => now(),
            ]);
        }

        $kalkulator = new KalkulatorRisetService;
        $jawaban = JawabanKab::query()->with('pertanyaanKab')->where('user_id', $mahasiswa->id)->get();
        $indeks = $kalkulator->hitungIndeksKab($jawaban, 'pre_test');

        // 6 butir knowledge * nilai 3 = 18; (18 / 30) * 100 = 60.0 (bukan 18/25 = 72.0)
        $this->assertSame(60.0, $indeks['knowledge']);
        $this->assertSame(100.0, $indeks['attitude']);
        $this->assertSame(100.0, $indeks['behavior']);
        $this->assertTrue($indeks['lengkap']);
    }

    public function test_rbac_memisahkan_akses_admin_dan_mahasiswa(): void
    {
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();
        $mahasiswa = User::query()->where('email', 'rafly.24021450028@radenfatah.ac.id')->firstOrFail();

        $this->actingAs($mahasiswa)->get('/admin/dasbor')->assertForbidden();
        $this->actingAs($admin)->get('/mahasiswa/dasbor')->assertForbidden();

        $this->post('/keluar');
        $this->post('/masuk', [
            'email' => 'admin@radenfatah.ac.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dasbor'));
    }

    public function test_alur_sekuensial_5_tahap_guard_simulasi_409_dan_rumus_sus_serta_ekspor_anonim(): void
    {
        $mahasiswa = User::query()->where('email', 'rafly.24021450028@radenfatah.ac.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        // Sebelum Pre-Test: Modul & Simulasi terkunci
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.modul.index'))
            ->assertRedirect(route('mahasiswa.kab.tampil', 'pre_test'));

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.simulasi.index'))
            ->assertRedirect(route('mahasiswa.kab.tampil', 'pre_test'));

        $daftarPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->orderBy('urutan')->get();
        $this->assertCount(15, $daftarPertanyaan);
        $butirA5 = $daftarPertanyaan->firstWhere('kode_butir', 'A5');
        $this->assertNotNull($butirA5);
        $this->assertNull($butirA5->kategori_ancaman_id);

        // Tahap 1: Isi Pre-Test (semua skala 4 => Indeks tiap dimensi = (20/25)*100 = 80)
        $jawabanPre = [];
        foreach ($daftarPertanyaan as $butir) {
            $jawabanPre[$butir->id] = 4;
        }

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.kab.simpan', 'pre_test'), ['jawaban' => $jawabanPre])
            ->assertRedirect(route('mahasiswa.modul.index'));

        // Tahap 2 Modul terbuka & Micro-Check tampil; Tahap 4 Post-Test masih terkunci
        $this->actingAs($mahasiswa)->get(route('mahasiswa.modul.index'))->assertOk();
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.modul.show', 'deteksi-phishing-dan-rekayasa-sosial'))
            ->assertOk()
            ->assertSee('MICRO-CHECK');

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.kab.tampil', 'post_test'))
            ->assertRedirect(route('mahasiswa.simulasi.index'));

        // Tahap 3: Kerjakan 6 skenario simulasi & uji Guard 1x percobaan (HTTP 409)
        $daftarSkenario = SkenarioSimulasi::query()
            ->with('opsiSimulasi')
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();

        $this->assertCount(6, $daftarSkenario);

        $skenarioPertama = $daftarSkenario->first();
        $opsiBenarPertama = $skenarioPertama->opsiSimulasi->firstWhere('adalah_benar', true);
        $opsiSalahPertama = $skenarioPertama->opsiSimulasi->firstWhere('adalah_benar', false);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.simulasi.show', $skenarioPertama->kode_skenario))
            ->assertOk()
            ->assertSee('SIMULASI EDUKASI SECURLAB — SEMUA KONTEN ADALAH REKAYASA');

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.simulasi.store', $skenarioPertama->kode_skenario), [
                'opsi_simulasi_id' => $opsiBenarPertama->id,
                'durasi_detik' => 14,
            ])
            ->assertRedirect(route('mahasiswa.simulasi.show', $skenarioPertama->kode_skenario));

        // Percobaan kedua wajib ditolak HTTP 409!
        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.simulasi.store', $skenarioPertama->kode_skenario), [
                'opsi_simulasi_id' => $opsiSalahPertama->id,
                'durasi_detik' => 8,
            ])
            ->assertStatus(409);

        $this->assertSame(1, RiwayatSimulasi::query()->where('user_id', $mahasiswa->id)->count());

        foreach ($daftarSkenario->slice(1) as $skenario) {
            $opsiBenar = $skenario->opsiSimulasi->firstWhere('adalah_benar', true);
            $this->actingAs($mahasiswa)
                ->post(route('mahasiswa.simulasi.store', $skenario->kode_skenario), [
                    'opsi_simulasi_id' => $opsiBenar->id,
                    'durasi_detik' => 12,
                ])
                ->assertRedirect(route('mahasiswa.simulasi.show', $skenario->kode_skenario));
        }

        // Tahap 5 (SUS) masih terkunci sebelum Post-Test selesai
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.evaluasi-sus.index'))
            ->assertRedirect(route('mahasiswa.kab.tampil', 'post_test'));

        // Tahap 4: Isi Post-Test (semua skala 5 => Indeks = 100)
        $jawabanPost = [];
        foreach ($daftarPertanyaan as $butir) {
            $jawabanPost[$butir->id] = 5;
        }

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.kab.simpan', 'post_test'), ['jawaban' => $jawabanPost])
            ->assertRedirect(route('mahasiswa.evaluasi-sus.index'));

        // Tahap 5: Isi Evaluasi SUS (skor sempurna 100.0 = Acceptable)
        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.evaluasi-sus.store'), [
                'p1' => 5,
                'p2' => 1,
                'p3' => 5,
                'p4' => 1,
                'p5' => 5,
                'p6' => 1,
                'p7' => 5,
                'p8' => 1,
                'p9' => 5,
                'p10' => 1,
                'komentar_saran' => 'Tema Night City Clean HUD sangat fokus, tajam, dan nyaman dibaca.',
            ])
            ->assertRedirect(route('mahasiswa.evaluasi-sus.index'));

        $evaluasi = EvaluasiSus::query()->where('user_id', $mahasiswa->id)->firstOrFail();
        $this->assertSame(100.0, $evaluasi->skor_sus);
        $this->assertSame('Acceptable', $evaluasi->kategori_kelayakan);

        // Uji Laporan Admin, Knowing-Doing Gap (80 - 100 = -20), serta Ekspor CSV & PDF Anonim (R01)
        $this->actingAs($admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('R01')
            ->assertSee('-20.0');

        $responCsv = $this->actingAs($admin)->get(route('admin.laporan.ekspor', 'csv'));
        $responCsv->assertOk();
        $isiCsv = $responCsv->streamedContent();
        $this->assertStringContainsString('R01', $isiCsv);
        $this->assertStringNotContainsString('Rafly Ahmad', $isiCsv);
        $this->assertStringNotContainsString('24021450028', $isiCsv);
        $this->assertStringNotContainsString('rafly.24021450028@radenfatah.ac.id', $isiCsv);

        $responPdf = $this->actingAs($admin)->get(route('admin.laporan.ekspor', 'pdf'));
        $responPdf->assertOk();
        $responPdf->assertHeader('Content-Type', 'application/pdf');
        $isiPdf = $responPdf->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $isiPdf);
        $this->assertStringContainsString('R01', $isiPdf);
        $this->assertStringNotContainsString('Rafly Ahmad', $isiPdf);
        $this->assertStringNotContainsString('24021450028', $isiPdf);
    }

    public function test_admin_crud_master_validasi_between_dan_kategori_kelayakan_sus(): void
    {
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dasbor'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kategori-ancaman.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.modul-edukasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.skenario-simulasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pertanyaan-kab.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.mahasiswa.index'))->assertOk();

        $kategori = KategoriAncaman::query()->firstOrFail();

        // Uji pesan kustom between:0,100 (FR-04.1) saat bobot_skor > 100
        $gagalBobot = $this->actingAs($admin)
            ->post(route('admin.skenario-simulasi.store'), [
                'kategori_ancaman_id' => $kategori->id,
                'kode_skenario' => 'SIM-99',
                'judul_skenario' => 'Uji Validasi Bobot',
                'tipe_tampilan' => 'halaman_login',
                'narasi_kasus' => 'Narasi uji.',
                'catatan_indikator' => 'Indikator uji.',
                'urutan' => 9,
                'indeks_benar' => 0,
                'opsi' => [
                    ['label_opsi' => 'A', 'teks_tindakan' => 'Opsi A', 'bobot_skor' => 150, 'penjelasan_umpan_balik' => 'Umpan balik A'],
                    ['label_opsi' => 'B', 'teks_tindakan' => 'Opsi B', 'bobot_skor' => 0, 'penjelasan_umpan_balik' => 'Umpan balik B'],
                    ['label_opsi' => 'C', 'teks_tindakan' => 'Opsi C', 'bobot_skor' => 0, 'penjelasan_umpan_balik' => 'Umpan balik C'],
                ],
            ]);

        $gagalBobot->assertSessionHasErrors([
            'opsi.0.bobot_skor' => 'Bobot skor opsi harus bernilai 0 sampai 100.',
        ]);

        // Uji tambah skenario baru valid dengan 3 opsi dinamis
        $this->actingAs($admin)
            ->post(route('admin.skenario-simulasi.store'), [
                'kategori_ancaman_id' => $kategori->id,
                'kode_skenario' => 'SIM-07',
                'judul_skenario' => 'Uji Keamanan Wi-Fi Publik Kampus',
                'tipe_tampilan' => 'halaman_login',
                'pengirim_tiruan' => 'Captive Portal Wi-Fi Gratis',
                'url_tiruan' => 'http://wifi-gratis-kampus.local/login',
                'narasi_kasus' => 'Jaringan Wi-Fi tanpa kunci meminta kredensial SIMAK utama Anda.',
                'catatan_indikator' => 'Hindari memasukkan kredensial SIMAK pada captive portal tidak resmi.',
                'urutan' => 7,
                'status_aktif' => '1',
                'indeks_benar' => 0,
                'opsi' => [
                    [
                        'label_opsi' => 'A',
                        'teks_tindakan' => 'Memutuskan sambungan Wi-Fi mencurigakan dan memakai jaringan seluler pribadi.',
                        'bobot_skor' => 100,
                        'penjelasan_umpan_balik' => 'Langkah paling aman.',
                    ],
                    [
                        'label_opsi' => 'B',
                        'teks_tindakan' => 'Memasukkan NIM dan kata sandi SIMAK.',
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Kredensial dapat disadap.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Tetap terhubung untuk mengakses akun sensitif.',
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Rawan serangan Man-in-the-Middle.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.skenario-simulasi.index'));

        $this->assertDatabaseHas('skenario_simulasi', ['kode_skenario' => 'SIM-07']);

        // Uji batas kategori_kelayakan EvaluasiSus (Marginal = 50, Not Acceptable = 0)
        $susMarginal = new EvaluasiSus([
            'p1' => 3, 'p2' => 3, 'p3' => 3, 'p4' => 3, 'p5' => 3,
            'p6' => 3, 'p7' => 3, 'p8' => 3, 'p9' => 3, 'p10' => 3,
        ]);
        $this->assertSame(50.0, $susMarginal->skor_sus);
        $this->assertSame('Marginal', $susMarginal->kategori_kelayakan);

        $susRendah = new EvaluasiSus([
            'p1' => 1, 'p2' => 5, 'p3' => 1, 'p4' => 5, 'p5' => 1,
            'p6' => 5, 'p7' => 1, 'p8' => 5, 'p9' => 1, 'p10' => 5,
        ]);
        $this->assertSame(0.0, $susRendah->skor_sus);
        $this->assertSame('Not Acceptable', $susRendah->kategori_kelayakan);
    }
}
