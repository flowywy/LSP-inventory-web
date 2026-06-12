<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Redirect tamu (belum login) ke halaman login
        $middleware->redirectGuestsTo('/login');

        // Redirect user yang sudah login ke dashboard jika coba buka /login
        $middleware->redirectUsersTo('/dashboard');

        // Daftarkan custom Authenticate middleware agar redirect ke /login
        // (bukan throw 401/exception) saat akses halaman yang butuh auth
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
