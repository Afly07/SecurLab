<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriAncaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriAncamanController extends Controller
{
    public function index(): View
    {
        $daftarKategori = KategoriAncaman::query()
            ->withCount(['modulEdukasi', 'skenarioSimulasi', 'pertanyaanKab'])
            ->orderBy('urutan')
            ->get();

        return view('admin.kategori-ancaman.index', compact('daftarKategori'));
    }

    public function create(): View
    {
        return view('admin.kategori-ancaman.form', [
            'kategoriAncaman' => new KategoriAncaman(['urutan' => KategoriAncaman::query()->count() + 1]),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate(
            [
                'kode_kategori' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:kategori_ancaman,kode_kategori'],
                'nama_kategori' => ['required', 'string', 'max:100'],
                'deskripsi' => ['required', 'string'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
            ],
            [
                'kode_kategori.required' => 'Kode kategori wajib diisi.',
                'kode_kategori.unique' => 'Kode kategori sudah digunakan.',
                'nama_kategori.required' => 'Nama kategori wajib diisi.',
                'deskripsi.required' => 'Deskripsi kategori wajib diisi.',
            ]
        );

        $tervalidasi['kode_kategori'] = strtoupper($tervalidasi['kode_kategori']);
        KategoriAncaman::query()->create($tervalidasi);

        return redirect()
            ->route('admin.kategori-ancaman.index')
            ->with('berhasil', 'Kategori ancaman baru berhasil ditambahkan.');
    }

    public function show(KategoriAncaman $kategoriAncaman): RedirectResponse
    {
        return redirect()->route('admin.kategori-ancaman.edit', $kategoriAncaman);
    }

    public function edit(KategoriAncaman $kategoriAncaman): View
    {
        return view('admin.kategori-ancaman.form', [
            'kategoriAncaman' => $kategoriAncaman,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, KategoriAncaman $kategoriAncaman): RedirectResponse
    {
        $tervalidasi = $request->validate(
            [
                'kode_kategori' => [
                    'required',
                    'string',
                    'max:30',
                    'alpha_dash',
                    Rule::unique('kategori_ancaman', 'kode_kategori')->ignore($kategoriAncaman->id),
                ],
                'nama_kategori' => ['required', 'string', 'max:100'],
                'deskripsi' => ['required', 'string'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
            ],
            [
                'kode_kategori.required' => 'Kode kategori wajib diisi.',
                'kode_kategori.unique' => 'Kode kategori sudah digunakan.',
                'nama_kategori.required' => 'Nama kategori wajib diisi.',
                'deskripsi.required' => 'Deskripsi kategori wajib diisi.',
            ]
        );

        $tervalidasi['kode_kategori'] = strtoupper($tervalidasi['kode_kategori']);
        $kategoriAncaman->update($tervalidasi);

        return redirect()
            ->route('admin.kategori-ancaman.index')
            ->with('berhasil', 'Data kategori ancaman berhasil diperbarui.');
    }

    public function destroy(KategoriAncaman $kategoriAncaman): RedirectResponse
    {
        if ($kategoriAncaman->modulEdukasi()->exists() || $kategoriAncaman->skenarioSimulasi()->exists()) {
            return back()->with('peringatan', 'Kategori ini tidak dapat dihapus karena masih memiliki modul edukasi atau skenario simulasi aktif (RESTRICT).');
        }

        $kategoriAncaman->delete();

        return redirect()
            ->route('admin.kategori-ancaman.index')
            ->with('berhasil', 'Kategori ancaman berhasil dihapus.');
    }
}
