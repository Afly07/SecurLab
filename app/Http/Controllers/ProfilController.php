<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman kelola profil akun & ganti kata sandi (UC-03).
     */
    public function edit(Request $request): View
    {
        return view('profil.edit', [
            'pengguna' => $request->user(),
        ]);
    }

    /**
     * Perbarui informasi profil pengguna (NIM dan peran bersifat read-only).
     */
    public function update(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        $aturan = [
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
        ];

        if ($pengguna->adalahMahasiswa()) {
            $aturan['angkatan'] = ['required', 'integer', 'min:2018', 'max:2030'];
            $aturan['jenis_kelamin'] = ['required', 'in:L,P'];
            $aturan['pernah_prasurvei'] = ['nullable', 'boolean'];
            $aturan['sudah_mk_keamanan'] = ['nullable', 'boolean'];
        }

        $tervalidasi = $request->validate(
            $aturan,
            [
                'nama.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Alamat email aktif wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.lowercase' => 'Alamat email harus menggunakan huruf kecil.',
                'email.unique' => 'Alamat email ini sudah digunakan akun lain.',
                'angkatan.required' => 'Tahun angkatan wajib dipilih.',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'jenis_kelamin.in' => 'Pilihan jenis kelamin harus L atau P.',
            ]
        );

        $atribut = [
            'nama' => $tervalidasi['nama'],
            'email' => $tervalidasi['email'],
        ];

        if ($pengguna->adalahMahasiswa()) {
            $atribut['angkatan'] = (int) $tervalidasi['angkatan'];
            $atribut['jenis_kelamin'] = $tervalidasi['jenis_kelamin'];
            $atribut['pernah_prasurvei'] = $request->boolean('pernah_prasurvei');
            $atribut['sudah_mk_keamanan'] = $request->boolean('sudah_mk_keamanan');
        }

        $pengguna->update($atribut);

        return redirect()
            ->route('profil.edit')
            ->with('berhasil', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi pengguna dengan verifikasi kata sandi lama.
     */
    public function updateSandi(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate(
            [
                'sandi_lama' => ['required', 'string', 'current_password'],
                'sandi_baru' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
                'sandi_lama.current_password' => 'Kata sandi saat ini tidak sesuai.',
                'sandi_baru.required' => 'Kata sandi baru wajib diisi.',
                'sandi_baru.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
                'sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]
        );

        $request->user()->update([
            'password' => Hash::make($tervalidasi['sandi_baru']),
        ]);

        return redirect()
            ->route('profil.edit')
            ->with('berhasil', 'Kata sandi akun berhasil diperbarui.');
    }
}
