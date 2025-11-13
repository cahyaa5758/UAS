<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login
        if (Auth::check()) {
            // UBAH: Periksa apakah kolom 'is_admin' bernilai 1 (True)
            if (Auth::user()->is_admin == 1) { 
                return $next($request);
            }
        }

        // Jika bukan admin (atau is_admin bukan 1), arahkan kembali
        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses sebagai Admin.');
    }
}