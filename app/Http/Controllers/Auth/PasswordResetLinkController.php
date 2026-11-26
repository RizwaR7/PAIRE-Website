<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Halaman "Lupa Password".
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Terima permintaan reset password.
     *
     * Permintaan hanya ditandai di database; admin yang memprosesnya dari
     * halaman Users. Pesan balasan SELALU sama (email terdaftar atau tidak)
     * agar orang luar tidak bisa menebak email mana yang terdaftar.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = Str::lower(trim($request->input('email')));

        // Hanya akun user biasa; jangan timpa permintaan yang masih menunggu
        User::where('email', $email)
            ->where('role', 'user')
            ->whereNull('password_reset_requested_at')
            ->update(['password_reset_requested_at' => now()]);

        return back()->with('status', __('forgot.sent'));
    }
}