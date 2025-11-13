<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

public function handle(Request $request, Closure $next)
{
    // Cek apakah user sudah login DAN apakah dia admin
    if (auth()->check() && auth()->user()->is_admin) {
        // Jika ya, lanjutkan request
        return $next($request);
    }

    // Jika tidak, tolak akses (403 Forbidden)
    abort(403, 'ANDA TIDAK MEMILIKI AKSES ADMIN.');
}
}
