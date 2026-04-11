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
        $request->authenticate();
        $request->session()->regenerate();

        $role = Auth::user()->role;

        // ── Log aktivitas login ──────────────────────────────────
        ActivityLog::catat(
            'login',
            'Sistem',
            Auth::user()->nama . ' login sebagai ' . ucwords(str_replace('_', ' ', $role))
        );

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