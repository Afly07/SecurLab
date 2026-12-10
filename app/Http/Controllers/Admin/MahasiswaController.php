<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim($request->string('cari')->toString());
        $angkatan = trim($request->string('angkatan')->toString());

        $daftarMahasiswa = User::query()
            ->where('peran', 'mahasiswa')
            ->withCount(['riwayatSimulasi', 'jawabanKab'])
            ->with('evaluasiSus')
            ->when($cari !== '', function ($q) use ($cari): void {
                $q->where(function ($sub) use ($cari): void {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('nim', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->when($angkatan !== '', fn ($q) => $q->where('angkatan', (int) $angkatan))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $daftarAngkatan = User::query()
            ->where('peran', 'mahasiswa')
            ->whereNotNull('angkatan')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

        return view('admin.mahasiswa.index', compact(
            'daftarMahasiswa',
            'daftarAngkatan',
            'cari',
            'angkatan'
        ));
    }

    public function create(): View
    {
        return view('admin.mahasiswa.form', [
            'mahasiswa' => new User(['angkatan' => (int) date('Y'), 'jenis_kelamin' => 'L']),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'lowercase',
                    'email',
                    'max:120',
                    'regex:/^[a-zA-Z0-9._%+-]+@radenfatah\.ac\.id$/i',
                    'unique:users,email',
                ],
                'nim' => ['required', 'string', 'max:20', 'unique:users,nim'],
                'angkatan' => ['required', 'integer', 'min:2018', 'max:2030'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'password' => ['required', 'string', 'min:8'],
            ],
            [
                'email.regex' => 'Email mahasiswa wajib berakhiran @radenfatah.ac.id.',
                'email.unique' => 'Email sudah terdaftar.',
                'nim.unique' => 'NIM sudah terdaftar.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
            ]
        );

        User::query()->create([
            'nama' => $tervalidasi['nama'],
            'email' => $tervalidasi['email'],
            'password' => Hash::make($tervalidasi['password']),
            'peran' => 'mahasiswa',
            'nim' => $tervalidasi['nim'],
            'angkatan' => (int) $tervalidasi['angkatan'],
            'jenis_kelamin' => $tervalidasi['jenis_kelamin'],
            'persetujuan_etik' => now(),
        ]);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('berhasil', 'Data akun mahasiswa berhasil ditambahkan.');
    }

    public function show(User $mahasiswa): RedirectResponse
    {
        return redirect()->route('admin.mahasiswa.edit', $mahasiswa);
    }

    public function edit(User $mahasiswa): View
    {
        abort_unless($mahasiswa->adalahMahasiswa(), 404);

        return view('admin.mahasiswa.form', [
            'mahasiswa' => $mahasiswa,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, User $mahasiswa): RedirectResponse
    {
        abort_unless($mahasiswa->adalahMahasiswa(), 404);

        $tervalidasi = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'lowercase',
                    'email',
                    'max:120',
                    'regex:/^[a-zA-Z0-9._%+-]+@radenfatah\.ac\.id$/i',
                    Rule::unique('users', 'email')->ignore($mahasiswa->id),
                ],
                'nim' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('users', 'nim')->ignore($mahasiswa->id),
                ],
                'angkatan' => ['required', 'integer', 'min:2018', 'max:2030'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'password' => ['nullable', 'string', 'min:8'],
            ],
            [
                'email.regex' => 'Email mahasiswa wajib berakhiran @radenfatah.ac.id.',
                'email.unique' => 'Email sudah terdaftar.',
                'nim.unique' => 'NIM sudah terdaftar.',
            ]
        );

        $atribut = [
            'nama' => $tervalidasi['nama'],
            'email' => $tervalidasi['email'],
            'nim' => $tervalidasi['nim'],
            'angkatan' => (int) $tervalidasi['angkatan'],
            'jenis_kelamin' => $tervalidasi['jenis_kelamin'],
        ];

        if (! empty($tervalidasi['password'])) {
            $atribut['password'] = Hash::make($tervalidasi['password']);
        }

        $mahasiswa->update($atribut);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('berhasil', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(User $mahasiswa): RedirectResponse
    {
        abort_unless($mahasiswa->adalahMahasiswa(), 404);

        $mahasiswa->delete();

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('berhasil', 'Akun mahasiswa beserta riwayat terkait berhasil dihapus.');
    }
}
