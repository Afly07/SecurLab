<?php

namespace Tests\Feature;

use App\Models\EvaluasiSus;
use App\Models\KategoriAncaman;
use App\Models\PertanyaanKab;
use App\Models\RiwayatSimulasi;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurLabAlurLengkapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pendaftaran_menerima_email_umum_validasi_pola_nim_dan_persetujuan_etik(): void
    {
        // Gagal jika NIM mengandung huruf atau kurang dari 9 digit
        $gagalNim = $this->post('/daftar', [
            'nama' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@gmail.com',
            'nim' => '24021ABC',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
        ]);

        $gagalNim->assertSessionHasErrors(['nim']);

        // Gagal tanpa centang persetujuan_etik
        $gagalEtik = $this->post('/daftar', [
            'nama' => 'Mahasiswa Uji',
            'email' => 'uji.mahasiswa@gmail.com',
            'nim' => '24021459999',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $gagalEtik->assertSessionHasErrors(['persetujuan_etik']);

        // Berhasil dengan email aktif biasa (Gmail) + NIM 11 digit
        $berhasil = $this->post('/daftar', [
            'nama' => 'Lulu Faza',
            'email' => 'lulufaza@gmail.com',
            'nim' => '24021450006',
            'angkatan' => 2024,
            'jenis_kelamin' => 'P',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
        ]);

        $berhasil->assertRedirect(route('mahasiswa.dasbor'));
        $this->assertDatabaseHas('users', [
            'email' => 'lulufaza@gmail.com',
            'peran' => 'mahasiswa',
            'nim' => '24021450006',
        ]);
    }

    public function test_rbac_memisahkan_akses_admin_dan_mahasiswa(): void
    {
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();
        $mahasiswa = User::query()->where('email', 'rafly.24021450028@radenfatah.ac.id')->firstOrFail();

        $this->actingAs($mahasiswa)->get('/admin/dasbor')->assertForbidden();
        $this->actingAs($admin)->get('/mahasiswa/dasbor')->assertForbidden();

        // Uji redirect login sesuai peran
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

        // Pastikan seeder memiliki 15 butir KAB dan A5 bernilai kategori_ancaman_id = NULL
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

        // Tahap 2 terbuka, namun Tahap 4 (Post-Test) masih terkunci karena simulasi 0/6
        $this->actingAs($mahasiswa)->get(route('mahasiswa.modul.index'))->assertOk();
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

        // Percobaan pertama pada SIM-01 berhasil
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

        // Percobaan kedua pada SIM-01 wajib ditolak dengan HTTP 409!
        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.simulasi.store', $skenarioPertama->kode_skenario), [
                'opsi_simulasi_id' => $opsiSalahPertama->id,
                'durasi_detik' => 8,
            ])
            ->assertStatus(409);

        $this->assertSame(1, RiwayatSimulasi::query()->where('user_id', $mahasiswa->id)->count());

        // Selesaikan sisa 5 skenario (semua memilih opsi benar = 100 poin)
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

        // Tahap 5: Isi Evaluasi SUS (ganjil = 5, genap = 1 => skor sempurna 100.0 = Acceptable)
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
                'komentar_saran' => 'Antarmuka cyberpunk sangat bersih dan mudah dipahami.',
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

    public function test_admin_crud_master_dan_kategori_kelayakan_sus(): void
    {
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        // Dasbor & halaman indeks 5 modul CRUD Master terbuka normal
        $this->actingAs($admin)->get(route('admin.dasbor'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kategori-ancaman.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.modul-edukasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.skenario-simulasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pertanyaan-kab.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.mahasiswa.index'))->assertOk();

        // Uji tambah skenario baru dengan 3 opsi dinamis
        $kategori = KategoriAncaman::query()->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.skenario-simulasi.store'), [
                'kategori_ancaman_id' => $kategori->id,
                'kode_skenario' => 'SIM-07',
                'judul_skenario' => 'Uji Keamanan Wi-Fi Publik Kampus',
                'tipe_tampilan' => 'halaman_login',
                'pengirim_tiruan' => 'Captive Portal Wi-Fi Gratis',
                'url_tiruan' => 'http://wifi-gratis-kampus.local/login',
                'narasi_kasus' => 'Jaringan Wi-Fi tanpa kunci meminta kredensial email utama Anda.',
                'catatan_indikator' => 'Hindari memasukkan kredensial sensitif pada captive portal tidak terenkripsi.',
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
                        'teks_tindakan' => 'Memasukkan email dan kata sandi SIAKAD.',
                        'bobot_skor' => 0,
                        'penjelasan_umpan_balik' => 'Kredensial dapat disadap.',
                    ],
                    [
                        'label_opsi' => 'C',
                        'teks_tindakan' => 'Tetap terhubung untuk transaksi perbankan.',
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
