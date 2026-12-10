<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\OpsiSimulasi;
use App\Models\RiwayatSimulasi;
use App\Models\SkenarioSimulasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SimulasiController extends Controller
{
    /**
     * Tampilkan daftar seluruh skenario simulasi 2D beserta status pengerjaan mahasiswa.
     */
    public function index(Request $request): View
    {
        $mahasiswa = $request->user();

        $daftarSkenario = SkenarioSimulasi::query()
            ->with('kategoriAncaman')
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();

        $riwayatPengguna = RiwayatSimulasi::query()
            ->with('opsiSimulasi')
            ->where('user_id', $mahasiswa->id)
            ->get()
            ->keyBy(fn (RiwayatSimulasi $item) => $item->opsiSimulasi?->skenario_simulasi_id);

        $jumlahSelesai = $daftarSkenario
            ->filter(fn (SkenarioSimulasi $s) => $riwayatPengguna->has($s->id))
            ->count();

        $semuaSelesai = $daftarSkenario->isNotEmpty() && $jumlahSelesai >= $daftarSkenario->count();

        return view('mahasiswa.simulasi.index', compact(
            'daftarSkenario',
            'riwayatPengguna',
            'jumlahSelesai',
            'semuaSelesai'
        ));
    }

    /**
     * Tampilkan ruang sandbox skenario simulasi sesuai tipe_tampilan atau hasil umpan balik.
     */
    public function show(Request $request, string $kode_skenario): View
    {
        $mahasiswa = $request->user();

        $skenario = SkenarioSimulasi::query()
            ->with(['kategoriAncaman', 'opsiSimulasi'])
            ->where('kode_skenario', $kode_skenario)
            ->where('status_aktif', true)
            ->firstOrFail();

        $riwayat = RiwayatSimulasi::query()
            ->with('opsiSimulasi')
            ->where('user_id', $mahasiswa->id)
            ->whereHas('opsiSimulasi', fn ($q) => $q->where('skenario_simulasi_id', $skenario->id))
            ->first();

        $opsiTerbaik = $skenario->opsiSimulasi->firstWhere('adalah_benar', true);

        $skenarioBerikutnya = SkenarioSimulasi::query()
            ->where('status_aktif', true)
            ->where('id', '!=', $skenario->id)
            ->whereDoesntHave('opsiSimulasi.riwayatSimulasi', fn ($q) => $q->where('user_id', $mahasiswa->id))
            ->orderBy('urutan')
            ->first();

        $semuaSimulasiSelesai = $mahasiswa->sudahSelesaiSemuaSimulasi();

        return view('mahasiswa.simulasi.show', compact(
            'skenario',
            'riwayat',
            'opsiTerbaik',
            'skenarioBerikutnya',
            'semuaSimulasiSelesai'
        ));
    }

    /**
     * Simpan keputusan 1x percobaan per skenario dengan DB::transaction() + lockForUpdate().
     */
    public function store(Request $request, string $kode_skenario): RedirectResponse|Response
    {
        $skenario = SkenarioSimulasi::query()
            ->where('kode_skenario', $kode_skenario)
            ->where('status_aktif', true)
            ->firstOrFail();

        $tervalidasi = $request->validate(
            [
                'opsi_simulasi_id' => [
                    'required',
                    'integer',
                    Rule::exists('opsi_simulasi', 'id')->where('skenario_simulasi_id', $skenario->id),
                ],
                'durasi_detik' => ['nullable', 'integer', 'min:0', 'max:65535'],
            ],
            [
                'opsi_simulasi_id.required' => 'Silakan pilih salah satu opsi tindakan terlebih dahulu.',
                'opsi_simulasi_id.exists' => 'Opsi tindakan yang dipilih tidak valid untuk skenario ini.',
            ]
        );

        $idPengguna = (int) auth()->id();

        $berhasilDisimpan = DB::transaction(function () use ($idPengguna, $skenario, $tervalidasi): bool {
            User::query()->whereKey($idPengguna)->lockForUpdate()->first();

            $sudahMengerjakan = RiwayatSimulasi::where('user_id', auth()->id())
                ->whereHas('opsiSimulasi', fn ($q) => $q->where('skenario_simulasi_id', $skenario->id))
                ->lockForUpdate()
                ->exists();

            if ($sudahMengerjakan) {
                return false;
            }

            RiwayatSimulasi::query()->create([
                'user_id' => $idPengguna,
                'opsi_simulasi_id' => (int) $tervalidasi['opsi_simulasi_id'],
                'waktu_dikerjakan' => now(),
                'durasi_detik' => isset($tervalidasi['durasi_detik']) ? (int) $tervalidasi['durasi_detik'] : null,
            ]);

            return true;
        });

        if (! $berhasilDisimpan) {
            return response()->view(
                'mahasiswa.simulasi.konflik',
                ['skenario' => $skenario],
                409
            );
        }

        $opsiDipilih = OpsiSimulasi::query()->find((int) $tervalidasi['opsi_simulasi_id']);
        $pesan = $opsiDipilih?->adalah_benar
            ? "Keputusan tepat! Anda memperoleh skor {$opsiDipilih->bobot_skor} poin pada {$skenario->kode_skenario}."
            : "Keputusan telah dikunci (skor {$opsiDipilih?->bobot_skor} poin). Pelajari indikator ancaman di bawah ini.";

        return redirect()
            ->route('mahasiswa.simulasi.show', $skenario->kode_skenario)
            ->with($opsiDipilih?->adalah_benar ? 'berhasil' : 'peringatan', $pesan);
    }
}
