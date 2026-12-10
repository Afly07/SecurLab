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
                'urutan' => PertanyaanKab::query()->count() + 1,
                'status_aktif' => true,
            ]),
            'daftarKategori' => $daftarKategori,
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate(
            [
                'kategori_ancaman_id' => ['nullable', 'exists:kategori_ancaman,id'],
                'kode_butir' => ['required', 'string', 'max:10', 'unique:pertanyaan_kab,kode_butir'],
                'dimensi' => ['required', 'in:knowledge,attitude,behavior'],
                'teks_pertanyaan' => ['required', 'string'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
                'status_aktif' => ['nullable', 'boolean'],
            ],
            [
                'kode_butir.required' => 'Kode butir pertanyaan wajib diisi.',
                'kode_butir.unique' => 'Kode butir sudah terdaftar.',
                'dimensi.required' => 'Dimensi KAB wajib dipilih.',
                'teks_pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            ]
        );

        $tervalidasi['kode_butir'] = strtoupper($tervalidasi['kode_butir']);
        $tervalidasi['kategori_ancaman_id'] = $request->filled('kategori_ancaman_id')
            ? (int) $tervalidasi['kategori_ancaman_id']
            : null;
        $tervalidasi['status_aktif'] = $request->boolean('status_aktif');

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
        $tervalidasi = $request->validate(
            [
                'kategori_ancaman_id' => ['nullable', 'exists:kategori_ancaman,id'],
                'kode_butir' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('pertanyaan_kab', 'kode_butir')->ignore($pertanyaanKab->id),
                ],
                'dimensi' => ['required', 'in:knowledge,attitude,behavior'],
                'teks_pertanyaan' => ['required', 'string'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
                'status_aktif' => ['nullable', 'boolean'],
            ],
            [
                'kode_butir.required' => 'Kode butir pertanyaan wajib diisi.',
                'kode_butir.unique' => 'Kode butir sudah terdaftar.',
                'teks_pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            ]
        );

        $tervalidasi['kode_butir'] = strtoupper($tervalidasi['kode_butir']);
        $tervalidasi['kategori_ancaman_id'] = $request->filled('kategori_ancaman_id')
            ? (int) $tervalidasi['kategori_ancaman_id']
            : null;
        $tervalidasi['status_aktif'] = $request->boolean('status_aktif');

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
}
