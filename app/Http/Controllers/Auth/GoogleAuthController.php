<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::error('Google Login Error', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Login Google dibatalkan atau gagal. Silakan coba lagi.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            if (! $user->is_active) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin.',
                ]);
            }

            if (! $user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        } else {
            $pembeliRole = Role::where('slug', 'pembeli')->firstOrFail();

            $user = User::create([
                'google_id' => $googleUser->getId(),
                'role_id' => $pembeliRole->id,
                'name' => Str::limit($googleUser->getName() ?: 'Pengguna Google', 100, ''),
                'username' => $this->generateUniqueUsername($googleUser->getEmail()),
                'email' => $googleUser->getEmail(),
                'email_verified_at' => now(),
                'password' => null,
                'is_active' => true,
            ]);
        }

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }

    private function generateUniqueUsername(string $email): string
    {
        $base = Str::of(Str::before($email, '@'))
            ->lower()
            ->replaceMatches('/[^a-z0-9_]/', '_')
            ->limit(40, '')
            ->toString();

        $base = $base !== '' ? $base : 'user';
        $username = $base;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base.'_'.$counter++;
        }

        return $username;
    }
}