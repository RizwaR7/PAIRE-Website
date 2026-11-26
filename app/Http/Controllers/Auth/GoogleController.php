<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    /**
     * Redirect ke Google OAuth.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Gagal login dengan Google: ' . $e->getMessage()]);
        }

        // Cari user berdasarkan google_id, atau email
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {
            // Cek apakah email sudah terdaftar (manual)
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Update user existing dengan google_id
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                ]);
            } else {
                // Buat user baru
                $user = User::create([
                    'name'      => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Google User',
                    'email'     => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                    'password'  => Hash::make(Str::random(32)), // random password
                    'role'      => 'user',
                ]);
            }
        }

        Auth::login($user, remember: true);

        // Cek jika user adalah admin, arahkan ke admin dashboard
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        // Arahkan user biasa ke root (/)
        return redirect()->intended('/');
    }
}