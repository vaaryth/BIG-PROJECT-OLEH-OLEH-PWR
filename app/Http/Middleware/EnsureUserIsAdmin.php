<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi untuk membatasi akses route khusus pengelola (admin) PurwoRasa.
 */
class EnsureUserIsAdmin
{
    /**
     * Memastikan pengguna sudah terautentikasi dan memiliki peran admin sebelum melanjutkan request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Tolak akses dengan HTTP 403 jika belum login atau bukan admin.
        abort_unless($request->user() && $request->user()->role === 'admin', 403, 'Halaman ini khusus pengelola PurwoRasa.');

        return $next($request);
    }
}