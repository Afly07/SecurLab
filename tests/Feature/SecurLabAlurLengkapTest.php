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
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SecurLabAlurLengkapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pendaftaran_email_gmail_regex_nim_dan_variabel_kontrol_riset(): void
    {
        // Penolakan NIM berhuruf, < 9 digit, dan > 12 digit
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

        // Registrasi sukses dengan Gmail + NIM 11 digit + variabel kontrol riset
        $berhasil = $this->post('/daftar', [
            'nama' => 'M. Ilham Alfarizi',
            'email' => 'ilham.alfarizi@gmail.com',
            'nim' => '24021450022',
            'angkatan' => 2024,
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'persetujuan_etik' => '1',
            'pernah_prasurvei' => '1',
            'sudah_mk_keamanan' => '1',
        ]);

        $berhasil->assertRedirect(route('mahasiswa.dasbor'));
        $this->assertDatabaseHas('users', [
            'email' => 'ilham.alfarizi@gmail.com',
            'peran' => 'mahasiswa',
            'nim' => '24021450022',
            'pernah_prasurvei' => 1,
            'sudah_mk_keamanan' => 1,
        ]);
    }

    public function test_uc03_kelola_profil_variabel_kontrol_nim_readonly_dan_ganti_sandi(): void
    {
        $mahasiswa = User::query()->where('email', 'rafly.24021450028@radenfatah.ac.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        $this->actingAs($mahasiswa)->get(route('profil.edit'))->assertOk()->assertSee('24021450028');
        $this->actingAs($admin)->get(route('profil.edit'))->assertOk()->assertSee('CONTROL CENTER');

        $this->actingAs($mahasiswa)
            ->put(route('profil.update'), [
                'nama' => 'Rafly Ahmad Terverifikasi',
                'email' => 'rafly.ahmad@gmail.com',
                'angkatan' => 2025,
                'jenis_kelamin' => 'L',
                'pernah_prasurvei' => '1',
                'sudah_mk_keamanan' => '0',
                'nim' => '99999999999',
                'peran' => 'admin',
            ])
            ->assertRedirect(route('profil.edit'));

        $segar = $mahasiswa->fresh();
        $this->assertSame('Rafly Ahmad Terverifikasi', $segar->nama);
        $this->assertSame('rafly.ahmad@gmail.com', $segar->email);
        $this->assertTrue($segar->pernah_prasurvei);
        $this->assertFalse($segar->sudah_mk_keamanan);
        $this->assertSame('24021450028', $segar->nim);
        $this->assertSame('mahasiswa', $segar->peran);

        $this->actingAs($segar)
            ->put(route('profil.sandi'), [
                'sandi_lama' => 'sandi-salah',
                'sandi_baru' => 'PassphraseBaru!2026',
                'sandi_baru_confirmation' => 'PassphraseBaru!2026',
            ])
            ->assertSessionHasErrors(['sandi_lama']);

        $this->actingAs($segar)
            ->put(route('profil.sandi'), [
                'sandi_lama' => 'password123',
                'sandi_baru' => 'PassphraseBaru!2026',
                'sandi_baru_confirmation' => 'PassphraseBaru!2026',
            ])
            ->assertRedirect(route('profil.edit'));

        $this->assertTrue(Hash::check('PassphraseBaru!2026', $segar->fresh()->password));
    }

    public function test_penilaian_knowledge_objektif_reverse_coding_a1_a5_b2_dan_rumus_minmax_0_100(): void
    {
        // Pastikan nol kemunculan 'SIAKAD' di seluruh konten seeder
        $this->assertSame(0, ModulEdukasi::query()->where('konten_materi', 'like', '%SIAKAD%')->orWhere('judul_modul', 'like', '%SIAKAD%')->count());
        $this->assertSame(0, SkenarioSimulasi::query()->where('narasi_kasus', 'like', '%SIAKAD%')->orWhere('judul_skenario', 'like', '%SIAKAD%')->orWhere('url_tiruan', 'like', '%siakad%')->count());
        $this->assertSame(0, OpsiSimulasi::query()->where('teks_tindakan', 'like', '%SIAKAD%')->orWhere('penjelasan_umpan_balik', 'like', '%SIAKAD%')->count());
        $this->assertSame(0, PertanyaanKab::query()->where('teks_pertanyaan', 'like', '%SIAKAD%')->count());

        $butirSemua = PertanyaanKab::query()->where('status_aktif', true)->orderBy('urutan')->get()->keyBy('kode_butir');
        $this->assertCount(15, $butirSemua);

        // Verifikasi metadata Proposal FINAL-v5: K1-K5 objektif_bs; A1, A5, B2 reverse-coded; A5 kategori NULL
        $this->assertSame('objektif_bs', $butirSemua['K1']->tipe_jawaban);
        $this->assertTrue($butirSemua['K1']->kunci_benar);
        $this->assertFalse($butirSemua['K2']->kunci_benar);
        $this->assertFalse($butirSemua['K3']->kunci_benar);
        $this->assertTrue($butirSemua['K4']->kunci_benar);
        $this->assertTrue($butirSemua['K5']->kunci_benar);

        $this->assertTrue($butirSemua['A1']->skor_terbalik);
        $this->assertTrue($butirSemua['A5']->skor_terbalik);
        $this->assertNull($butirSemua['A5']->kategori_ancaman_id);
        $this->assertTrue($butirSemua['B2']->skor_terbalik);
        $this->assertFalse($butirSemua['A2']->skor_terbalik);

        $mhs = User::factory()->create();

        // Skenario uji presisi rumus:
        // - Knowledge: jawab 3 benar (K1=1, K2=0, K3=0) & 2 salah (K4=0, K5=0) => 3/5 * 100 = 60.0%
        // - Attitude: semua skor efektif = 5 (A1[rev]=1, A2=5, A3=5, A4=5, A5[rev]=1) => ((25 - 5) / 20) * 100 = 100.0%
        // - Behavior: semua skor efektif = 1 (B1=1, B2[rev]=5, B3=1, B4=1, B5=1) => ((5 - 5) / 20) * 100 = 0.0%
        $petaNilaiUji = [
            'K1' => 1, 'K2' => 0, 'K3' => 0, 'K4' => 0, 'K5' => 0,
            'A1' => 1, 'A2' => 5, 'A3' => 5, 'A4' => 5, 'A5' => 1,
            'B1' => 1, 'B2' => 5, 'B3' => 1, 'B4' => 1, 'B5' => 1,
        ];

        foreach ($petaNilaiUji as $kode => $nilai) {
            JawabanKab::query()->create([
                'user_id' => $mhs->id,
                'pertanyaan_kab_id' => $butirSemua[$kode]->id,
                'tahap' => 'pre_test',
                'nilai_likert' => $nilai,
                'waktu_isi' => now(),
            ]);
        }

        $kalkulator = new KalkulatorRisetService;
        $jawaban = JawabanKab::query()->with('pertanyaanKab')->where('user_id', $mhs->id)->get();
        $hasil = $kalkulator->hitungIndeksKab($jawaban, 'pre_test');

        $this->assertSame(60.0, $hasil['knowledge']);
        $this->assertSame(100.0, $hasil['attitude']);
        $this->assertSame(0.0, $hasil['behavior']);
        $this->assertTrue($hasil['lengkap']);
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

    public function test_alur_5_tahap_ethical_sandbox_guard_409_tahap_retensi_dan_uupdp_anonim(): void
    {
        $mahasiswa = User::query()->where('email', 'rafly.24021450028@radenfatah.ac.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        // Sebelum Pre-Test: Modul, Simulasi, dan Retensi terkunci
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.modul.index'))
            ->assertRedirect(route('mahasiswa.kab.tampil', 'pre_test'));

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.kab.tampil', 'retensi'))
            ->assertRedirect(route('mahasiswa.kab.tampil', 'pre_test'));

        $daftarPertanyaan = PertanyaanKab::query()->where('status_aktif', true)->orderBy('urutan')->get();

        // Tahap 1: Isi Pre-Test (K semua benar = 100%; A & B semua efektif 4 => ((20-5)/20)*100 = 75.0%)
        $jawabanPre = [];
        foreach ($daftarPertanyaan as $butir) {
            if ($butir->tipe_jawaban === 'objektif_bs') {
                $jawabanPre[$butir->id] = $butir->kunci_benar ? 1 : 0;
            } else {
                $jawabanPre[$butir->id] = $butir->skor_terbalik ? 2 : 4;
            }
        }

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.kab.simpan', 'pre_test'), ['jawaban' => $jawabanPre])
            ->assertRedirect(route('mahasiswa.modul.index'));

        // Tahap 2 Modul terbuka & memuat rujukan NIST SP 800-63B serta Tabayyun
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.modul.show', 'arsitektur-kata-sandi-kuat-dan-benteng-2fa'))
            ->assertOk()
            ->assertSee('NIST SP 800-63B')
            ->assertSee('Amanah');

        // Tahap 3: Verifikasi Ethical Sandbox SIM-01 (tanpa atribut name pada #sandbox-uji-sandi + banner larangan sandi asli)
        $daftarSkenario = SkenarioSimulasi::query()
            ->with('opsiSimulasi')
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();

        $sim01 = $daftarSkenario->firstWhere('kode_skenario', 'SIM-01');
        $halamanSim01 = $this->actingAs($mahasiswa)->get(route('mahasiswa.simulasi.show', 'SIM-01'));
        $halamanSim01->assertOk();
        $halamanSim01->assertSee('SIMULASI EDUKASI SECURLAB — SEMUA KONTEN ADALAH REKAYASA');
        $halamanSim01->assertSee('JANGAN KETIK KATA SANDI ASLI ANDA');
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*id="sandbox-uji-sandi"[^>]*name=/i', $halamanSim01->getContent());

        // Uji Guard 1x percobaan SIM-01 (percobaan kedua wajib HTTP 409)
        $opsiBenar01 = $sim01->opsiSimulasi->firstWhere('adalah_benar', true);
        $opsiSalah01 = $sim01->opsiSimulasi->firstWhere('adalah_benar', false);

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.simulasi.store', 'SIM-01'), [
                'opsi_simulasi_id' => $opsiBenar01->id,
                'durasi_detik' => 15,
            ])
            ->assertRedirect(route('mahasiswa.simulasi.show', 'SIM-01'));

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.simulasi.store', 'SIM-01'), [
                'opsi_simulasi_id' => $opsiSalah01->id,
                'durasi_detik' => 6,
            ])
            ->assertStatus(409);

        $this->assertSame(1, RiwayatSimulasi::query()->where('user_id', $mahasiswa->id)->count());

        // Selesaikan sisa 5 skenario (rata-rata simulasi = 100.0)
        foreach ($daftarSkenario->where('kode_skenario', '!=', 'SIM-01') as $skenario) {
            $opsiBenar = $skenario->opsiSimulasi->firstWhere('adalah_benar', true);
            $this->actingAs($mahasiswa)
                ->post(route('mahasiswa.simulasi.store', $skenario->kode_skenario), [
                    'opsi_simulasi_id' => $opsiBenar->id,
                    'durasi_detik' => 11,
                ])
                ->assertRedirect(route('mahasiswa.simulasi.show', $skenario->kode_skenario));
        }

        // Sebelum SUS tuntas, rute Retensi masih terkunci
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.kab.tampil', 'retensi'))
            ->assertRedirect(route('mahasiswa.kab.tampil', 'post_test'));

        // Tahap 4: Isi Post-Test (semua skor maksimum 100%)
        $jawabanMaks = [];
        foreach ($daftarPertanyaan as $butir) {
            $jawabanMaks[$butir->id] = $butir->tipe_jawaban === 'objektif_bs'
                ? ($butir->kunci_benar ? 1 : 0)
                : ($butir->skor_terbalik ? 1 : 5);
        }

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.kab.simpan', 'post_test'), ['jawaban' => $jawabanMaks])
            ->assertRedirect(route('mahasiswa.evaluasi-sus.index'));

        // Sebelum SUS disimpan, Retensi diarahkan ke SUS
        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.kab.tampil', 'retensi'))
            ->assertRedirect(route('mahasiswa.evaluasi-sus.index'));

        // Tahap 5: Isi Evaluasi SUS (100.0 = Acceptable)
        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.evaluasi-sus.store'), [
                'p1' => 5, 'p2' => 1, 'p3' => 5, 'p4' => 1, 'p5' => 5,
                'p6' => 1, 'p7' => 5, 'p8' => 1, 'p9' => 5, 'p10' => 1,
                'komentar_saran' => 'Sangat jernih dan interaktif.',
            ])
            ->assertRedirect(route('mahasiswa.evaluasi-sus.index'));

        $evaluasi = EvaluasiSus::query()->where('user_id', $mahasiswa->id)->firstOrFail();
        $this->assertSame(100.0, $evaluasi->skor_sus);
        $this->assertSame('Acceptable', $evaluasi->kategori_kelayakan);

        // Tahap Retensi (1–2 Minggu): kini terbuka dan dapat disimpan
        $this->actingAs($mahasiswa)->get(route('mahasiswa.kab.tampil', 'retensi'))->assertOk();
        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.kab.simpan', 'retensi'), ['jawaban' => $jawabanMaks])
            ->assertRedirect(route('mahasiswa.evaluasi-sus.index'));

        $this->assertTrue($mahasiswa->fresh()->sudahRetensi());

        // Verifikasi UU PDP No. 27/2022: Halaman HTML /admin/laporan, CSV, & PDF ketiganya BEBAS nama/NIM/email individu!
        // Komparasi Gap = Behavior Pre (75.0) - Simulasi (100.0) = -25.0
        $halamanLaporan = $this->actingAs($admin)->get(route('admin.laporan.index'));
        $halamanLaporan->assertOk();
        $halamanLaporan->assertSee('R01');
        $halamanLaporan->assertSee('-25.0');
        $halamanLaporan->assertDontSee('Rafly Ahmad');
        $halamanLaporan->assertDontSee('24021450028');
        $halamanLaporan->assertDontSee('rafly.24021450028@radenfatah.ac.id');

        $responCsv = $this->actingAs($admin)->get(route('admin.laporan.ekspor', 'csv'));
        $responCsv->assertOk();
        $isiCsv = $responCsv->streamedContent();
        $this->assertStringContainsString('R01', $isiCsv);
        $this->assertStringContainsString('Retensi_Knowledge', $isiCsv);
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

    public function test_admin_crud_master_kab_objektif_between_bobot_dan_sus_marginal(): void
    {
        $admin = User::query()->where('email', 'admin@radenfatah.ac.id')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dasbor'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kategori-ancaman.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.modul-edukasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.skenario-simulasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pertanyaan-kab.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.mahasiswa.index'))->assertOk();

        $kategori = KategoriAncaman::query()->firstOrFail();

        // Uji CRUD PertanyaanKab objektif_bs + HAIS-Q
        $this->actingAs($admin)
            ->post(route('admin.pertanyaan-kab.store'), [
                'kategori_ancaman_id' => $kategori->id,
                'kode_butir' => 'K6',
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'objektif_bs',
                'kunci_benar' => '1',
                'area_fokus_haisq' => 'Password Mgmt',
                'teks_pertanyaan' => 'Password Manager terenkripsi membantu mencegah pemakaian ulang kata sandi.',
                'urutan' => 16,
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('admin.pertanyaan-kab.index'));

        $this->assertDatabaseHas('pertanyaan_kab', [
            'kode_butir' => 'K6',
            'tipe_jawaban' => 'objektif_bs',
            'area_fokus_haisq' => 'Password Mgmt',
        ]);

        // Uji pesan kustom between:0,100 pada SkenarioSimulasiController
        $this->actingAs($admin)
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
            ])
            ->assertSessionHasErrors([
                'opsi.0.bobot_skor' => 'Bobot skor opsi harus bernilai 0 sampai 100.',
            ]);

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

    public function test_alur_lupa_kata_sandi_terintegrasi_api_brevo_dan_token_sekali_pakai(): void
    {
        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<uji-securlab@brevo.com>'], 201),
        ]);

        config([
            'services.brevo.key' => 'xkeysib-kunci-uji-otomatis-securlab',
            'services.brevo.sender_email' => 'hwisnu98@gmail.com',
            'services.brevo.sender_name' => 'SecurLab',
        ]);

        $this->get('/masuk')
            ->assertOk()
            ->assertSee('Lupa kata sandi?');

        $this->get('/lupa-sandi')
            ->assertOk()
            ->assertSee('LUPA KATA SANDI');

        // Anti-enumerasi: email tidak terdaftar tetap membalas pesan netral tanpa menembak API Brevo
        $this->post('/lupa-sandi', ['email' => 'tidak.terdaftar@gmail.com'])
            ->assertSessionHas('status_email');
        Http::assertNothingSent();

        // Email terdaftar mengirim payload ke API Brevo dan menyimpan token ter-hash
        $tautanTerekstrak = null;
        $this->post('/lupa-sandi', ['email' => 'Rafly.24021450028@radenfatah.ac.id'])
            ->assertSessionHas('status_email');

        Http::assertSent(function (HttpClientRequest $req) use (&$tautanTerekstrak): bool {
            $data = $req->data();
            if (preg_match('#https?://[^\s]+/reset-sandi/([A-Za-z0-9]+)\?email=[^\s]+#', (string) ($data['textContent'] ?? ''), $cocok)) {
                $tautanTerekstrak = $cocok[1];
            }

            return $req->url() === 'https://api.brevo.com/v3/smtp/email'
                && $req->hasHeader('api-key', 'xkeysib-kunci-uji-otomatis-securlab')
                && ($data['sender']['email'] ?? '') === 'hwisnu98@gmail.com'
                && ($data['to'][0]['email'] ?? '') === 'rafly.24021450028@radenfatah.ac.id';
        });

        $this->assertNotNull($tautanTerekstrak);

        $barisToken = DB::table('password_reset_tokens')
            ->where('email', 'rafly.24021450028@radenfatah.ac.id')
            ->first();
        $this->assertNotNull($barisToken);
        $this->assertNotSame($tautanTerekstrak, $barisToken->token);
        $this->assertTrue(Hash::check($tautanTerekstrak, $barisToken->token));

        $this->get('/reset-sandi/'.$tautanTerekstrak.'?email=rafly.24021450028@radenfatah.ac.id')
            ->assertOk()
            ->assertSee('ATUR ULANG SANDI');

        // Penolakan token palsu
        $this->post('/reset-sandi', [
            'token' => 'token-palsu-tidak-sah',
            'email' => 'rafly.24021450028@radenfatah.ac.id',
            'password' => 'FrasaSandiBaru!2026',
            'password_confirmation' => 'FrasaSandiBaru!2026',
        ])->assertSessionHasErrors(['email']);

        // Reset berhasil dengan token asli + token langsung terhapus (1x pakai)
        $this->post('/reset-sandi', [
            'token' => $tautanTerekstrak,
            'email' => 'rafly.24021450028@radenfatah.ac.id',
            'password' => 'FrasaSandiBaru!2026',
            'password_confirmation' => 'FrasaSandiBaru!2026',
        ])->assertRedirect(route('masuk'));

        $this->assertNull(
            DB::table('password_reset_tokens')->where('email', 'rafly.24021450028@radenfatah.ac.id')->first()
        );

        // Token lama tidak bisa dipakai kedua kalinya
        $this->post('/reset-sandi', [
            'token' => $tautanTerekstrak,
            'email' => 'rafly.24021450028@radenfatah.ac.id',
            'password' => 'SandiLainLagi!2026',
            'password_confirmation' => 'SandiLainLagi!2026',
        ])->assertSessionHasErrors(['email']);

        // Login menggunakan kata sandi baru berhasil
        $this->post('/masuk', [
            'email' => 'rafly.24021450028@radenfatah.ac.id',
            'password' => 'FrasaSandiBaru!2026',
        ])->assertRedirect(route('mahasiswa.dasbor'));
    }
}
