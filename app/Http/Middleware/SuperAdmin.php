<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Mengecek apakah user sudah login DAN rolenya adalah superadmin
        if (auth()->check() && auth()->user()->role === 'superadmin') {
            return $next($request);
        }

        // Jika bukan superadmin, tampilkan pesan error 403 (Forbidden)
        abort(403, 'Maaf, Anda tidak memiliki akses ke halaman manajemen ini.');
    }
}