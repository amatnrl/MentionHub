<?php

use App\Models\OAuthIdentity;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

test('user baru dibuat otomatis saat pertama kali login lewat provider', function () {
    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'google-123',
        'email' => 'baru@example.com',
        'name' => 'Pengguna Baru',
    ]));

    $this->get(route('social.callback', 'google'))->assertRedirect(route('dashboard'));

    $user = User::query()->where('email', 'baru@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('Pengguna Baru')
        ->and($user->hasRole('user'))->toBeTrue()
        ->and($user->email_verified_at)->not->toBeNull()
        ->and(Auth::id())->toBe($user->id);

    expect(OAuthIdentity::query()
        ->where('provider', 'google')
        ->where('provider_user_id', 'google-123')
        ->where('user_id', $user->id)
        ->exists())->toBeTrue();
});

test('user dengan identity yang sudah ada langsung login tanpa duplikasi', function () {
    $user = User::factory()->create();
    OAuthIdentity::factory()->create([
        'user_id' => $user->id,
        'provider' => 'github',
        'provider_user_id' => 'gh-999',
    ]);

    Socialite::fake('github', SocialiteUser::fake([
        'id' => 'gh-999',
        'email' => $user->email,
        'name' => $user->name,
    ]));

    $this->get(route('social.callback', 'github'))->assertRedirect(route('dashboard'));

    expect(Auth::id())->toBe($user->id)
        ->and(OAuthIdentity::query()->where('provider', 'github')->where('provider_user_id', 'gh-999')->count())->toBe(1);
});

test('akun otomatis tertaut kalau email sudah terdaftar lewat provider berbeda', function () {
    $user = User::factory()->create(['email' => 'existing@example.com']);

    Socialite::fake('facebook', SocialiteUser::fake([
        'id' => 'fb-555',
        'email' => 'existing@example.com',
        'name' => $user->name,
    ]));

    $this->get(route('social.callback', 'facebook'))->assertRedirect(route('dashboard'));

    expect(Auth::id())->toBe($user->id)
        ->and(User::query()->where('email', 'existing@example.com')->count())->toBe(1);

    expect(OAuthIdentity::query()
        ->where('provider', 'facebook')
        ->where('provider_user_id', 'fb-555')
        ->where('user_id', $user->id)
        ->exists())->toBeTrue();
});

test('provider yang tidak didukung ditolak oleh route', function () {
    $this->get('/auth/twitter/redirect')->assertNotFound();
    $this->get('/auth/twitter/callback')->assertNotFound();
});

test('kegagalan mengambil data dari provider menampilkan pesan error tanpa membuat user', function () {
    Socialite::fake('google', fn () => throw new RuntimeException('provider unavailable'));

    $response = $this->get(route('social.callback', 'google'));

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('social-error');

    expect(User::query()->count())->toBe(0);
});
