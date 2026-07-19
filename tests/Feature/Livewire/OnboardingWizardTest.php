<?php

use App\Livewire\OnboardingWizard;
use App\Models\Keyword;
use App\Models\User;
use Livewire\Livewire;

test('user yang belum onboarding diarahkan ke wizard saat membuka beranda', function () {
    $user = User::factory()->needsOnboarding()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('onboarding'));
});

test('user yang sudah onboarding tidak diarahkan ulang', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();
});

test('wizard maju dari langkah 1 ke langkah 2', function () {
    $user = User::factory()->needsOnboarding()->create();

    Livewire::actingAs($user)
        ->test(OnboardingWizard::class)
        ->assertSet('step', 1)
        ->call('nextStep')
        ->assertSet('step', 2);
});

test('menambah kata kunci pertama membuat record dan lanjut ke langkah 3', function () {
    $user = User::factory()->needsOnboarding()->create();

    Livewire::actingAs($user)
        ->test(OnboardingWizard::class)
        ->set('step', 2)
        ->set('term', '@saya_sendiri')
        ->call('addFirstKeyword')
        ->assertSet('step', 3);

    expect(Keyword::query()->where('user_id', $user->id)->where('term', '@saya_sendiri')->exists())->toBeTrue();
});

test('selesai menandai onboarding selesai dan redirect ke beranda', function () {
    $user = User::factory()->needsOnboarding()->create();

    Livewire::actingAs($user)
        ->test(OnboardingWizard::class)
        ->call('finish')
        ->assertRedirect(route('dashboard'));

    expect($user->fresh()->hasCompletedOnboarding())->toBeTrue();
});

test('lewati wizard langsung menandai onboarding selesai tanpa kata kunci', function () {
    $user = User::factory()->needsOnboarding()->create();

    Livewire::actingAs($user)->test(OnboardingWizard::class)->call('finish');

    expect($user->fresh()->hasCompletedOnboarding())->toBeTrue()
        ->and(Keyword::query()->where('user_id', $user->id)->count())->toBe(0);
});
