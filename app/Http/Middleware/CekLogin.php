<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role = 'admin'): Response
    {
        // 1. Cek session login pake guard 'web' biar sinkron ama browser
        if (!Auth::guard('web')->check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu, bos!');
        }

        // Ambil data user yang lagi aktif login di web
        $user = Auth::guard('web')->user();

        // 2. Validasi role secara ketat
        if ($user->role !== $role) {
            // Kalau role-nya bukan admin, baru kita logout guard web-nya
            Auth::guard('web')->logout();
            return redirect('/login')->with('error', 'Akses ditolak! Halaman ini khusus untuk role: ' . $role);
        }

        return $next($request);
    }
}