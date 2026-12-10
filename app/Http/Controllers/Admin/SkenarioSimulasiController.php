<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriAncaman;
use App\Models\OpsiSimulasi;
use App\Models\SkenarioSimulasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkenarioSimulasiController extends Controller
{
    public function index(): View
    {
        $daftarSkenario = SkenarioSimulasi::query()
            ->with('kategoriAncaman')
            ->withCount('opsiSimulasi')
            ->orderBy('urutan')
            ->get();

        return view('admin.skenario-simulasi.index', compact('daftarSkenario'));
    }

    public function create(): View
    {
        $daftarKategori = KategoriAncaman::query()->orderBy('urutan')->get();
        $nomorUrut = SkenarioSimulasi::query()->count() + 1;

        $opsiAwal = [
            ['label_opsi' => 'A', 'teks_tindakan' => '', 'bobot_skor' => 100, 'penjelasan_umpan_balik' => '', 'adalah_benar' => true],
            ['label_opsi' => 'B', 'teks_tindakan' => '', 'bobot_skor' => 20, 'penjelasan_umpan_balik' => '', 'adalah_benar' => false],
            ['label_opsi' => 'C', 'teks_tindakan' => '', 'bobot_skor' => 0, 'penjelasan_umpan_balik' => '', 'adalah_benar' => false],
            ['label_opsi' => 'D', 'teks_tindakan' => '', 'bobot_skor' => 0, 'penjelasan_umpan_balik' => '', 'adalah_benar' => false],
        ];

        return view('admin.skenario-simulasi.form', [
            'skenarioSimulasi' => new SkenarioSimulasi([
                'kode_skenario' => 'SIM-'.str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT),
                'tipe_tampilan' => 'pesan_chat',
                'urutan' => $nomorUrut,
                'status_aktif' => true,
            ]),
            'daftarKategori' => $daftarKategori,
            'daftarOpsiForm' => $opsiAwal,
            'indeksBenarAwal' => 0,
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tervalidasi = $this->validasiSkenario($request);

        DB::transaction(function () use ($request, $tervalidasi): void {
            $skenario = SkenarioSimulasi::query()->create([
                'kategori_ancaman_id' => (int) $tervalidasi['kategori_ancaman_id'],
                'kode_skenario' => strtoupper($tervalidasi['kode_skenario']),
                'judul_skenario' => $tervalidasi['judul_skenario'],
                'tipe_tampilan' => $tervalidasi['tipe_tampilan'],
                'pengirim_tiruan' => $tervalidasi['pengirim_tiruan'] ?? null,
                'url_tiruan' => $tervalidasi['url_tiruan'] ?? null,
                'narasi_kasus' => $tervalidasi['narasi_kasus'],
                'catatan_indikator' => $tervalidasi['catatan_indikator'],
                'urutan' => (int) $tervalidasi['urutan'],
                'status_aktif' => $request->boolean('status_aktif'),
            ]);

            $indeksBenar = (int) $tervalidasi['indeks_benar'];
            $hurufLabel = ['A', 'B', 'C', 'D'];

            foreach (array_values($tervalidasi['opsi']) as $idx => $opsi) {
                OpsiSimulasi::query()->create([
                    'skenario_simulasi_id' => $skenario->id,
                    'label_opsi' => $hurufLabel[$idx] ?? chr(65 + $idx),
                    'teks_tindakan' => $opsi['teks_tindakan'],
                    'adalah_benar' => $idx === $indeksBenar,
                    'bobot_skor' => (int) $opsi['bobot_skor'],
                    'penjelasan_umpan_balik' => $opsi['penjelasan_umpan_balik'],
                ]);
            }
        });

        return redirect()
            ->route('admin.skenario-simulasi.index')
            ->with('berhasil', 'Skenario simulasi beserta opsi tindakan berhasil disimpan.');
    }

    public function show(SkenarioSimulasi $skenarioSimulasi): RedirectResponse
    {
        return redirect()->route('admin.skenario-simulasi.edit', $skenarioSimulasi);
    }

    public function edit(SkenarioSimulasi $skenarioSimulasi): View
    {
        $skenarioSimulasi->load('opsiSimulasi');
        $daftarKategori = KategoriAncaman::query()->orderBy('urutan')->get();

        $daftarOpsiForm = $skenarioSimulasi->opsiSimulasi
            ->values()
            ->map(fn (OpsiSimulasi $o) => [
                'id' => $o->id,
                'label_opsi' => $o->label_opsi,
                'teks_tindakan' => $o->teks_tindakan,
                'bobot_skor' => $o->bobot_skor,
                'penjelasan_umpan_balik' => $o->penjelasan_umpan_balik,
                'adalah_benar' => $o->adalah_benar,
            ])
            ->all();

        $indeksBenarAwal = 0;
        foreach ($daftarOpsiForm as $idx => $op) {
            if (! empty($op['adalah_benar'])) {
                $indeksBenarAwal = $idx;
                break;
            }
        }

        return view('admin.skenario-simulasi.form', [
            'skenarioSimulasi' => $skenarioSimulasi,
            'daftarKategori' => $daftarKategori,
            'daftarOpsiForm' => $daftarOpsiForm,
            'indeksBenarAwal' => $indeksBenarAwal,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, SkenarioSimulasi $skenarioSimulasi): RedirectResponse
    {
        $tervalidasi = $this->validasiSkenario($request, $skenarioSimulasi->id);

        $pesanGalat = DB::transaction(function () use ($request, $tervalidasi, $skenarioSimulasi): ?string {
            $skenarioSimulasi->update([
                'kategori_ancaman_id' => (int) $tervalidasi['kategori_ancaman_id'],
                'kode_skenario' => strtoupper($tervalidasi['kode_skenario']),
                'judul_skenario' => $tervalidasi['judul_skenario'],
                'tipe_tampilan' => $tervalidasi['tipe_tampilan'],
                'pengirim_tiruan' => $tervalidasi['pengirim_tiruan'] ?? null,
                'url_tiruan' => $tervalidasi['url_tiruan'] ?? null,
                'narasi_kasus' => $tervalidasi['narasi_kasus'],
                'catatan_indikator' => $tervalidasi['catatan_indikator'],
                'urutan' => (int) $tervalidasi['urutan'],
                'status_aktif' => $request->boolean('status_aktif'),
            ]);

            $opsiLama = $skenarioSimulasi->opsiSimulasi()->orderBy('label_opsi')->get()->values();
            $opsiBaru = array_values($tervalidasi['opsi']);
            $indeksBenar = (int) $tervalidasi['indeks_benar'];
            $hurufLabel = ['A', 'B', 'C', 'D'];

            // Periksa jika ada opsi lama berlebih yang hendak dihapus namun sudah dipakai riwayat
            if ($opsiLama->count() > count($opsiBaru)) {
                for ($i = count($opsiBaru); $i < $opsiLama->count(); $i++) {
                    if ($opsiLama[$i]->riwayatSimulasi()->exists()) {
                        return 'Jumlah opsi tidak dapat dikurangi karena opsi '.$opsiLama[$i]->label_opsi.' sudah memiliki riwayat jawaban mahasiswa.';
                    }
                    $opsiLama[$i]->delete();
                }
            }

            foreach ($opsiBaru as $idx => $dataOpsi) {
                $atribut = [
                    'label_opsi' => $hurufLabel[$idx] ?? chr(65 + $idx),
                    'teks_tindakan' => $dataOpsi['teks_tindakan'],
                    'adalah_benar' => $idx === $indeksBenar,
                    'bobot_skor' => (int) $dataOpsi['bobot_skor'],
                    'penjelasan_umpan_balik' => $dataOpsi['penjelasan_umpan_balik'],
                ];

                if (isset($opsiLama[$idx])) {
                    $opsiLama[$idx]->update($atribut);
                } else {
                    $skenarioSimulasi->opsiSimulasi()->create($atribut);
                }
            }

            return null;
        });

        if ($pesanGalat !== null) {
            return back()->withInput()->with('peringatan', $pesanGalat);
        }

        return redirect()
            ->route('admin.skenario-simulasi.index')
            ->with('berhasil', 'Skenario simulasi dan opsi jawaban berhasil diperbarui.');
    }

    public function destroy(SkenarioSimulasi $skenarioSimulasi): RedirectResponse
    {
        $sudahDipakai = $skenarioSimulasi->opsiSimulasi()
            ->whereHas('riwayatSimulasi')
            ->exists();

        if ($sudahDipakai) {
            return back()->with('peringatan', 'Skenario tidak dapat dihapus karena sudah dikerjakan oleh mahasiswa. Silakan nonaktifkan status skenario bila diperlukan.');
        }

        $skenarioSimulasi->delete();

        return redirect()
            ->route('admin.skenario-simulasi.index')
            ->with('berhasil', 'Skenario simulasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasiSkenario(Request $request, ?int $abaikanId = null): array
    {
        return $request->validate(
            [
                'kategori_ancaman_id' => ['required', 'exists:kategori_ancaman,id'],
                'kode_skenario' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('skenario_simulasi', 'kode_skenario')->ignore($abaikanId),
                ],
                'judul_skenario' => ['required', 'string', 'max:150'],
                'tipe_tampilan' => ['required', 'in:pesan_chat,halaman_login,uji_sandi,privasi_akun'],
                'pengirim_tiruan' => ['nullable', 'string', 'max:120'],
                'url_tiruan' => ['nullable', 'string', 'max:255'],
                'narasi_kasus' => ['required', 'string'],
                'catatan_indikator' => ['required', 'string'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
                'status_aktif' => ['nullable', 'boolean'],
                'opsi' => ['required', 'array', 'min:3', 'max:4'],
                'opsi.*.teks_tindakan' => ['required', 'string', 'max:255'],
                'opsi.*.bobot_skor' => ['required', 'integer', 'min:0', 'max:100'],
                'opsi.*.penjelasan_umpan_balik' => ['required', 'string'],
                'indeks_benar' => ['required', 'integer', 'min:0', 'max:3'],
            ],
            [
                'kode_skenario.unique' => 'Kode skenario sudah digunakan.',
                'opsi.min' => 'Skenario simulasi wajib memiliki minimal 3 opsi jawaban.',
                'opsi.max' => 'Skenario simulasi maksimal memiliki 4 opsi jawaban.',
                'opsi.*.teks_tindakan.required' => 'Teks tindakan pada setiap opsi wajib diisi.',
                'opsi.*.bobot_skor.between' => 'Bobot skor opsi harus bernilai 0 sampai 100.',
                'opsi.*.penjelasan_umpan_balik.required' => 'Penjelasan umpan balik pada setiap opsi wajib diisi.',
            ]
        );
    }
}
