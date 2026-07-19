<?php

use App\Livewire\Beranda;
use App\Models\Capture;
use App\Models\Keyword;
use App\Models\TelegramGroup;
use App\Models\User;
use Livewire\Livewire;

test('tamu diarahkan ke login', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('kartu statistik menghitung data milik user yang login saja', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $group = TelegramGroup::factory()->create(['is_active' => true]);
    Keyword::factory()->create(['user_id' => $user->id, 'is_active' => true]);
    Keyword::factory()->create(['user_id' => $user->id, 'is_active' => false]);

    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $group->id,
        'status' => Capture::STATUS_UNREAD,
        'captured_at' => today(),
    ]);
    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $group->id,
        'status' => Capture::STATUS_READ,
        'captured_at' => today()->subDays(2),
    ]);

    // milik user lain, tidak boleh ikut terhitung
    Capture::factory()->create([
        'user_id' => $otherUser->id,
        'telegram_group_id' => $group->id,
        'status' => Capture::STATUS_UNREAD,
        'captured_at' => today(),
    ]);

    Livewire::actingAs($user)
        ->test(Beranda::class)
        ->assertSet('stats', [
            'hari_ini' => 1,
            'belum_dibaca' => 1,
            'grup_aktif' => 1,
            'kata_kunci_aktif' => 1,
        ]);
});

test('tangkapan terbaru hanya menampilkan milik user yang login', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownCapture = Capture::factory()->create(['user_id' => $user->id]);
    Capture::factory()->create(['user_id' => $otherUser->id]);

    Livewire::actingAs($user)
        ->test(Beranda::class)
        ->assertSee($ownCapture->telegramGroup->title);

    expect(Livewire::actingAs($user)->test(Beranda::class)->get('tangkapanTerbaru'))->toHaveCount(1);
});
