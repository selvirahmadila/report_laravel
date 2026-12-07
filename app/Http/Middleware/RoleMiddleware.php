<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan user sudah login
        |--------------------------------------------------------------------------
        */

        if (!auth()->check()) {
            return redirect()->route('login');
        }


        /*
        |--------------------------------------------------------------------------
        | Role yang sedang login
        |--------------------------------------------------------------------------
        */

        $userRole = auth()->user()->role;


        /*
        |--------------------------------------------------------------------------
        | Cek role
        |--------------------------------------------------------------------------
        */

        if ($userRole !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }


        /*
        |--------------------------------------------------------------------------
        | Lanjutkan request
        |--------------------------------------------------------------------------
        */

        return $next($request);
    }
}
