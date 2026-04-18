<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. CEK REAL-TIME: Apakah akun masih aktif?
        if (!Auth::user()->status_aktif) {
            Auth::logout(); // Keluar dari sistem

            // Hancurkan sesi agar tidak bisa digunakan lagi (Keamanan ekstra)
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Gagal Akses! Akun Anda telah dinonaktifkan oleh Admin BPS.');
        }

        // 3. Cek apakah role user sesuai
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}