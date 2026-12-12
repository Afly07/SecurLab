<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriAncaman;
use App\Models\PertanyaanKab;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PertanyaanKabController extends Controller
{
    public function index(): View
    {
        $daftarPertanyaan = PertanyaanKab::query()
            ->with('kategoriAncaman')
            ->orderBy('urutan')
            ->get();

        return view('admin.pertanyaan-kab.index', compact('daftarPertanyaan'));
    }

    public function create(): View
    {
        $daftarKategori = KategoriAncaman::query()->orderBy('urutan')->get();

        return view('admin.pertanyaan-kab.form', [
            'pertanyaanKab' => new PertanyaanKab([
                'dimensi' => 'knowledge',
                'tipe_jawaban' => 'likert_5',
                'kunci_benar' => true,
                'skor_terbalik' => false,
                'urutan' => PertanyaanKab::query()->count() + 1,
                'status_aktif' => true,
            ]),
            'daftarKategori' => $daftarKategori,
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tervalidasi = $this->validasiButir($request);

        PertanyaanKab::query()->create($tervalidasi);

        return redirect()
            ->route('admin.pertanyaan-kab.index')
            ->with('berhasil', 'Butir pertanyaan KAB berhasil ditambahkan.');
    }

    public function show(PertanyaanKab $pertanyaanKab): RedirectResponse
    {
        return redirect()->route('admin.pertanyaan-kab.edit', $pertanyaanKab);
    }

    public function edit(PertanyaanKab $pertanyaanKab): View
    {
        $daftarKategori = KategoriAncaman::query()->orderBy('urutan')->get();

        return view('admin.pertanyaan-kab.form', [
            'pertanyaanKab' => $pertanyaanKab,
            'daftarKategori' => $daftarKategori,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, PertanyaanKab $pertanyaanKab): RedirectResponse
    {
        $tervalidasi = $this->validasiButir($request, $pertanyaanKab->id);

        $pertanyaanKab->update($tervalidasi);

        return redirect()
            ->route('admin.pertanyaan-kab.index')
            ->with('berhasil', 'Butir pertanyaan KAB berhasil diperbarui.');
    }

    public function destroy(PertanyaanKab $pertanyaanKab): RedirectResponse
    {
        if ($pertanyaanKab->jawabanKab()->exists()) {
            return back()->with('peringatan', 'Butir ini sudah memiliki jawaban mahasiswa (RESTRICT). Silakan nonaktifkan status_aktif bila tidak digunakan lagi.');
        }

        $pertanyaanKab->delete();

        return redirect()
            ->route('admin.pertanyaan-kab.index')
            ->with('berhasil', 'Butir pertanyaan KAB berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasiButir(Request $request, ?int $abaikanId = null): array
    {
        $tervalidasi = $request->validate(
            [
                'kategori_ancaman_id' => ['nullable', 'exists:kategori_ancaman,id'],
                'kode_butir' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('pertanyaan_kab', 'kode_butir')->ignore($abaikanId),
                ],
                'dimensi' => ['required', 'in:knowledge,attitude,behavior'],
                'tipe_jawaban' => ['required', 'in:objektif_bs,likert_5'],
                'kunci_benar' => ['nullable', 'required_if:tipe_jawaban,objektif_bs', 'boolean'],
                'skor_terbalik' => ['nullable', 'boolean'],
                'area_fokus_haisq' => ['nullable', 'string', 'max:60'],
                'teks_pertanyaan' => ['required', 'string'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
                'status_aktif' => ['nullable', 'boolean'],
            ],
            [
                'kode_butir.required' => 'Kode butir pertanyaan wajib diisi.',
                'kode_butir.unique' => 'Kode butir sudah terdaftar.',
                'dimensi.required' => 'Dimensi KAB wajib dipilih.',
                'tipe_jawaban.required' => 'Tipe jawaban wajib dipilih.',
                'kunci_benar.required_if' => 'Kunci jawaban Benar/Salah wajib ditentukan untuk butir tes objektif.',
                'teks_pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            ]
        );

        $adalahObjektif = $tervalidasi['tipe_jawaban'] === 'objektif_bs';

        return [
            'kategori_ancaman_id' => $request->filled('kategori_ancaman_id')
                ? (int) $tervalidasi['kategori_ancaman_id']
                : null,
            'kode_butir' => strtoupper($tervalidasi['kode_butir']),
            'dimensi' => $tervalidasi['dimensi'],
            'tipe_jawaban' => $tervalidasi['tipe_jawaban'],
            'kunci_benar' => $adalahObjektif ? (bool) $tervalidasi['kunci_benar'] : null,
            'skor_terbalik' => $adalahObjektif ? false : $request->boolean('skor_terbalik'),
            'area_fokus_haisq' => $tervalidasi['area_fokus_haisq'] ?? null,
            'teks_pertanyaan' => $tervalidasi['teks_pertanyaan'],
            'urutan' => (int) $tervalidasi['urutan'],
            'status_aktif' => $request->boolean('status_aktif'),
        ];
    }
}
