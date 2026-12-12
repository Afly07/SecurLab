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
                'email' => ['required', 'string', 'lowercase', 'email', 'max:120', 'unique:users,email'],
                'nim' => ['required', 'string', 'regex:/^\d{9,12}$/', 'unique:users,nim'],
                'angkatan' => ['required', 'integer', 'min:2018', 'max:2030'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'password' => ['required', 'string', 'min:8'],
                'pernah_prasurvei' => ['nullable', 'boolean'],
                'sudah_mk_keamanan' => ['nullable', 'boolean'],
            ],
            [
                'nama.required' => 'Nama lengkap mahasiswa wajib diisi.',
                'email.required' => 'Email aktif mahasiswa wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'nim.required' => 'NIM mahasiswa wajib diisi.',
                'nim.regex' => 'NIM harus terdiri dari 9 sampai 12 digit angka tanpa spasi atau huruf.',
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
            'pernah_prasurvei' => $request->boolean('pernah_prasurvei'),
            'sudah_mk_keamanan' => $request->boolean('sudah_mk_keamanan'),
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
                    Rule::unique('users', 'email')->ignore($mahasiswa->id),
                ],
                'nim' => [
                    'required',
                    'string',
                    'regex:/^\d{9,12}$/',
                    Rule::unique('users', 'nim')->ignore($mahasiswa->id),
                ],
                'angkatan' => ['required', 'integer', 'min:2018', 'max:2030'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'password' => ['nullable', 'string', 'min:8'],
                'pernah_prasurvei' => ['nullable', 'boolean'],
                'sudah_mk_keamanan' => ['nullable', 'boolean'],
            ],
            [
                'nama.required' => 'Nama lengkap mahasiswa wajib diisi.',
                'email.required' => 'Email aktif mahasiswa wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'nim.required' => 'NIM mahasiswa wajib diisi.',
                'nim.regex' => 'NIM harus terdiri dari 9 sampai 12 digit angka tanpa spasi atau huruf.',
                'nim.unique' => 'NIM sudah terdaftar.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
            ]
        );

        $atribut = [
            'nama' => $tervalidasi['nama'],
            'email' => $tervalidasi['email'],
            'nim' => $tervalidasi['nim'],
            'angkatan' => (int) $tervalidasi['angkatan'],
            'jenis_kelamin' => $tervalidasi['jenis_kelamin'],
            'pernah_prasurvei' => $request->boolean('pernah_prasurvei'),
            'sudah_mk_keamanan' => $request->boolean('sudah_mk_keamanan'),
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
