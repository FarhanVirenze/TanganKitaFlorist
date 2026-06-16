<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // If user exists, update google_id and FORCE update avatar with the latest one from Google
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => $user->email_verified_at ?? now(), // Ensure email is marked verified
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(16)), // Random password
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'customer', // Default role
                    'email_verified_at' => now(), // Mark email as verified immediately
                ]);
            }

            // Login user and set remember token (true)
            Auth::login($user, true);

            $roleName = ucfirst($user->role);

            // Redirect based on role
            if ($user->role === 'owner') {
                return redirect()->route('owner.dashboard')->with('success', "Anda berhasil login sebagai {$roleName}!");
            } elseif ($user->role === 'florist') {
                return redirect()->route('florist.dashboard')->with('success', "Anda berhasil login sebagai {$roleName}!");
            } else {
                return redirect()->route('home')->with('success', "Anda berhasil login sebagai {$roleName}!");
            }

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }
}
