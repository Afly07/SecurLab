<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KategoriAncaman;
use App\Models\ModulEdukasi;
use App\Models\SkenarioSimulasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModulController extends Controller
{
    /**
     * Tampilkan daftar kartu modul edukasi dengan fitur pencarian & filter per pilar ancaman.
     */
    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('cari')->toString());
        $kodeKategori = trim($request->string('kategori')->toString());

        $daftarKategori = KategoriAncaman::query()
            ->orderBy('urutan')
            ->get();

        $daftarModul = ModulEdukasi::query()
            ->with('kategoriAncaman')
            ->where('status_aktif', true)
            ->when($kodeKategori !== '', function ($query) use ($kodeKategori): void {
                $query->whereHas('kategoriAncaman', fn ($q) => $q->where('kode_kategori', $kodeKategori));
            })
            ->when($kataKunci !== '', function ($query) use ($kataKunci): void {
                $query->where(function ($sub) use ($kataKunci): void {
                    $sub->where('judul_modul', 'like', "%{$kataKunci}%")
                        ->orWhere('ringkasan', 'like', "%{$kataKunci}%")
                        ->orWhere('konten_materi', 'like', "%{$kataKunci}%");
                });
            })
            ->orderBy('urutan')
            ->get();

        return view('mahasiswa.modul.index', compact(
            'daftarKategori',
            'daftarModul',
            'kataKunci',
            'kodeKategori'
        ));
    }

    /**
     * Tampilkan halaman baca satu modul edukasi berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $modul = ModulEdukasi::query()
            ->with('kategoriAncaman')
            ->where('slug', $slug)
            ->where('status_aktif', true)
            ->firstOrFail();

        $kontenHtml = Str::markdown($modul->konten_materi, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $skenarioTerkait = SkenarioSimulasi::query()
            ->where('kategori_ancaman_id', $modul->kategori_ancaman_id)
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();

        return view('mahasiswa.modul.show', compact('modul', 'kontenHtml', 'skenarioTerkait'));
    }
}
