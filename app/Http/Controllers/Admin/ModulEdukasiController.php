<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriAncaman;
use App\Models\ModulEdukasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ModulEdukasiController extends Controller
{
    public function index(): View
    {
        $daftarModul = ModulEdukasi::query()
            ->with('kategoriAncaman')
            ->orderBy('urutan')
            ->get();

        return view('admin.modul-edukasi.index', compact('daftarModul'));
    }

    public function create(): View
    {
        $daftarKategori = KategoriAncaman::query()->orderBy('urutan')->get();

        return view('admin.modul-edukasi.form', [
            'modulEdukasi' => new ModulEdukasi([
                'estimasi_menit' => 4,
                'urutan' => ModulEdukasi::query()->count() + 1,
                'status_aktif' => true,
            ]),
            'daftarKategori' => $daftarKategori,
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->filled('slug') && $request->filled('judul_modul')) {
            $request->merge(['slug' => Str::slug($request->string('judul_modul')->toString())]);
        }

        $tervalidasi = $request->validate(
            [
                'kategori_ancaman_id' => ['required', 'exists:kategori_ancaman,id'],
                'judul_modul' => ['required', 'string', 'max:150'],
                'slug' => ['required', 'string', 'max:160', 'unique:modul_edukasi,slug'],
                'ringkasan' => ['required', 'string'],
                'konten_materi' => ['required', 'string'],
                'estimasi_menit' => ['required', 'integer', 'min:1', 'max:120'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
                'status_aktif' => ['nullable', 'boolean'],
            ],
            [
                'kategori_ancaman_id.required' => 'Kategori ancaman wajib dipilih.',
                'judul_modul.required' => 'Judul modul wajib diisi.',
                'slug.unique' => 'Slug URL modul sudah digunakan.',
                'ringkasan.required' => 'Ringkasan modul wajib diisi.',
                'konten_materi.required' => 'Konten materi wajib diisi.',
            ]
        );

        $tervalidasi['status_aktif'] = $request->boolean('status_aktif');
        ModulEdukasi::query()->create($tervalidasi);

        return redirect()
            ->route('admin.modul-edukasi.index')
            ->with('berhasil', 'Modul edukasi baru berhasil ditambahkan.');
    }

    public function show(ModulEdukasi $modulEdukasi): RedirectResponse
    {
        return redirect()->route('admin.modul-edukasi.edit', $modulEdukasi);
    }

    public function edit(ModulEdukasi $modulEdukasi): View
    {
        $daftarKategori = KategoriAncaman::query()->orderBy('urutan')->get();

        return view('admin.modul-edukasi.form', [
            'modulEdukasi' => $modulEdukasi,
            'daftarKategori' => $daftarKategori,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, ModulEdukasi $modulEdukasi): RedirectResponse
    {
        if (! $request->filled('slug') && $request->filled('judul_modul')) {
            $request->merge(['slug' => Str::slug($request->string('judul_modul')->toString())]);
        }

        $tervalidasi = $request->validate(
            [
                'kategori_ancaman_id' => ['required', 'exists:kategori_ancaman,id'],
                'judul_modul' => ['required', 'string', 'max:150'],
                'slug' => [
                    'required',
                    'string',
                    'max:160',
                    Rule::unique('modul_edukasi', 'slug')->ignore($modulEdukasi->id),
                ],
                'ringkasan' => ['required', 'string'],
                'konten_materi' => ['required', 'string'],
                'estimasi_menit' => ['required', 'integer', 'min:1', 'max:120'],
                'urutan' => ['required', 'integer', 'min:1', 'max:255'],
                'status_aktif' => ['nullable', 'boolean'],
            ],
            [
                'kategori_ancaman_id.required' => 'Kategori ancaman wajib dipilih.',
                'judul_modul.required' => 'Judul modul wajib diisi.',
                'slug.unique' => 'Slug URL modul sudah digunakan.',
                'ringkasan.required' => 'Ringkasan modul wajib diisi.',
                'konten_materi.required' => 'Konten materi wajib diisi.',
            ]
        );

        $tervalidasi['status_aktif'] = $request->boolean('status_aktif');
        $modulEdukasi->update($tervalidasi);

        return redirect()
            ->route('admin.modul-edukasi.index')
            ->with('berhasil', 'Modul edukasi berhasil diperbarui.');
    }

    public function destroy(ModulEdukasi $modulEdukasi): RedirectResponse
    {
        $modulEdukasi->delete();

        return redirect()
            ->route('admin.modul-edukasi.index')
            ->with('berhasil', 'Modul edukasi berhasil dihapus.');
    }
}
