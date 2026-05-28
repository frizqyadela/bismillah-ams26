<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Cek username dan password (Bawaan Breeze)
        $request->authenticate();

        // 2. GEMBOK BARU: Cek Status Aktif
        // Jika status_aktif bernilai 0 (false), maka tendang keluar!
        if (!Auth::user()->status_aktif) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Login Gagal! Akun Anda telah dinonaktifkan. Silakan hubungi Admin.',
            ]);
        }

        // 3. Jika aman dan aktif, lanjutkan masuk sistem
        $request->session()->regenerate();

        $role = Auth::user()->role;

        // ── Log aktivitas login ──────────────────────────────────
        ActivityLog::catat(
            'login',
            'Sistem',
            Auth::user()->nama . ' login sebagai ' . ucwords(str_replace('_', ' ', $role))
        );

        // ── Cek Pesan Belum Terbaca ──────────────────────────────
        $unreadMsg = \App\Models\Message::where('receiver_id', Auth::id())->whereNull('read_at')->count();
        if ($unreadMsg > 0) {
            $request->session()->flash('warning', "Halo! Anda memiliki {$unreadMsg} pesan baru yang belum dibaca.");
        }

        return redirect(match($role) {
            'admin'        => '/admin/dashboard',
            'ketua_tim'    => '/ketua-tim/dashboard',
            'tim_keuangan' => '/tim-keuangan/dashboard',
            'supervisor'   => '/supervisor/dashboard',
            default        => '/admin/dashboard',
        });
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // ── Log aktivitas logout ─────────────────────────────────
        if (Auth::check()) {
            ActivityLog::catat(
                'logout',
                'Sistem',
                Auth::user()->nama . ' logout dari sistem'
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}