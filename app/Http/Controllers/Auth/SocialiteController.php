<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OAuthIdentity;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

class SocialiteController extends Controller
{
    public const SUPPORTED_PROVIDERS = ['google', 'github', 'facebook'];

    public function redirect(string $provider): SymfonyRedirectResponse
    {
        $this->ensureProviderIsSupported($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        $this->ensureProviderIsSupported($provider);

        try {
            $socialiteUser = Socialite::driver($provider)->user();
        } catch (Throwable) {
            return redirect()->route('login')->with(
                'social-error',
                'Gagal masuk lewat '.ucfirst($provider).'. Silakan coba lagi.'
            );
        }

        $identity = OAuthIdentity::query()
            ->where('provider', $provider)
            ->where('provider_user_id', $socialiteUser->getId())
            ->first();

        if ($identity) {
            Auth::login($identity->user, true);

            return redirect()->intended(route('dashboard', absolute: false));
        }

        $email = $socialiteUser->getEmail();

        if (blank($email)) {
            return redirect()->route('login')->with(
                'social-error',
                ucfirst($provider).' tidak membagikan alamat email Anda. Coba provider lain atau daftar manual.'
            );
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $socialiteUser->getName() ?: ($socialiteUser->getNickname() ?: $email),
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
            ]);

            // email_verified_at bukan mass-assignable secara sengaja (lihat User::$fillable);
            // di sini aman karena diisi dari data yang sudah diverifikasi provider OAuth, bukan input user.
            $user->forceFill(['email_verified_at' => now()])->save();

            $user->assignRole('user');

            event(new Registered($user));
        }

        $user->oauthIdentities()->create([
            'provider' => $provider,
            'provider_user_id' => $socialiteUser->getId(),
        ]);

        Auth::login($user, true);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function ensureProviderIsSupported(string $provider): void
    {
        abort_unless(in_array($provider, self::SUPPORTED_PROVIDERS, true), 404);
    }
}
