<?php

use App\Models\User;

test('tamu diarahkan ke login', function () {
    $this->get(route('help'))->assertRedirect(route('login'));
});

test('user yang belum menyelesaikan onboarding tetap bisa membuka halaman bantuan', function () {
    $user = User::factory()->needsOnboarding()->create();

    $this->actingAs($user)->get(route('help'))->assertOk();
});

test('halaman bantuan menampilkan ketiga langkah', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('help'))
        ->assertOk()
        ->assertSee('BotFather')
        ->assertSee('Mode Privasi')
        ->assertSee('Mengundang Bot ke Grup');
});

test('halaman bantuan menjelaskan kata kunci dan balasan otomatis', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('help'))
        ->assertOk()
        ->assertSee('Mengatur Kata Kunci')
        ->assertSee('Balasan Otomatis')
        ->assertSee('Yang paling sering tertukar')
        ->assertSee('Balasan Otomatis Tidak Terkirim');
});
