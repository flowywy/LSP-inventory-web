<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * 
 *
 * Middleware ini berjalan pada semua route dengan middleware 'guest'.
 * Jika user sudah login dan mencoba akses /login, Laravel akan redirect
 * ke route yang ditentukan di sini.
 *
 * Masalah umum: default redirect ke '/home' yang tidak ada → error 404,
 * atau ke '/' yang redirect balik ke '/login' → loop.
 *
 * Solusi: arahkan langsung ke route('dashboard').
 */
class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Redirect ke dashboard jika sudah login
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
