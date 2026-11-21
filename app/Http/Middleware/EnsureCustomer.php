<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomer
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('warning', 'Silakan masuk untuk mengakses halaman pelanggan.');
        }

        // Jika admin masuk ke area pelanggan, kita izinkan atau arahkan sesuai kebutuhan
        // Tetapi jika role bukan 'user' atau 'admin', tolak
        if (! Auth::user()->isUser() && ! Auth::user()->isAdmin()) {
            Auth::logout();

            return redirect()->route('login')->withErrors(['email' => 'Akses ditolak.']);
        }

        return $next($request);
    }
}
