<?php

use App\Http\Middleware\CekPeran;
use App\Http\Middleware\CekTahapMahasiswa;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'peran' => CekPeran::class,
            'tahap' => CekTahapMahasiswa::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('masuk'));

        $middleware->redirectUsersTo(function (Request $request): string {
            if ($request->user()?->adalahAdmin()) {
                return route('admin.dasbor');
            }

            return route('mahasiswa.dasbor');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
