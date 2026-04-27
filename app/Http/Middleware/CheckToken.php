<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckToken
{
    public function handle(Request $request, Closure $next)
    {
        // Jika tidak ada token di session, tendang ke halaman login
        if (!Session::has('token')) {
            return redirect('/')->withErrors(['message' => 'Akses ditolak! Silakan login terlebih dahulu.']);
        }

        // Jika ada token, silakan lanjut ke halaman yang dituju
        return $next($request);
    }
}