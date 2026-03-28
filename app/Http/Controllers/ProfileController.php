<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function gantiPassword(Request $request)
    {
        $request->validate([
            'password_lama'              => 'required',
            'password_baru'              => 'required|min:6|confirmed',
            'password_baru_confirmation' => 'required',
        ], [
            'password_lama.required'              => 'Password lama wajib diisi.',
            'password_baru.required'              => 'Password baru wajib diisi.',
            'password_baru.min'                   => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed'             => 'Konfirmasi password tidak cocok.',
            'password_baru_confirmation.required' => 'Konfirmasi password wajib diisi.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->password_baru)]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diperbarui.');
    }
}