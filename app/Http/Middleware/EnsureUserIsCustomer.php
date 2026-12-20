<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi untuk membatasi akses fitur belanja khusus pelanggan PurwoRasa.
 */
class EnsureUserIsCustomer
{
    /**
     * Memastikan pengguna sudah terautentikasi dan memiliki peran customer sebelum melanjutkan request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Tolak akses dengan HTTP 403 jika belum login atau bukan akun pelanggan.
        abort_unless(
            $request->user() && $request->user()->role === 'customer',
            403,
            'Fitur belanja hanya tersedia untuk akun pelanggan.'
        );

        return $next($request);
    }
}