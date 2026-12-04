<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    /**
     * Pastikan pengguna memiliki peran yang sesuai (admin / mahasiswa).
     */
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        $pengguna = $request->user();

        if (! $pengguna) {
            return redirect()->route('masuk');
        }

        if ($pengguna->peran !== $peran) {
            abort(403, 'Akses ditolak. Akun Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
