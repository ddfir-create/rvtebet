<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect('/login?error=google_auth_failed');
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            $baseUsername = Str::slug($googleUser->getName() ?? 'pasien', '');
            $username = $baseUsername ?: 'pasien';
            while (User::where('username', $username)->exists()) {
                $username = ($baseUsername ?: 'pasien') . rand(100, 9999);
            }

            $user = User::create([
                'name' => $googleUser->getName() ?? 'Pasien Google',
                'username' => $username,
                'email' => $googleUser->getEmail(),
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
            ]);
        } else {
            $user->update([
                'provider' => $user->provider ?: 'google',
                'provider_id' => $user->provider_id ?: $googleUser->getId(),
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
            ]);
        }

        if ($user->roles()->count() === 0) {
            $user->assignRole('pasien');
        }

        Auth::login($user, true);

        return redirect('/pendaftaran-online');
    }
}
