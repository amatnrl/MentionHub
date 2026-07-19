<?php

use App\Livewire\Recap;
use App\Models\Capture;
use App\Models\TelegramGroup;
use App\Models\User;
use Livewire\Livewire;

test('tamu diarahkan ke login', function () {
    $this->get(route('recap.index'))->assertRedirect(route('login'));
});

test('ringkasan hanya menghitung tangkapan milik user yang login', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Capture::factory()->create(['user_id' => $user->id, 'telegram_group_id' => $group->id, 'captured_at' => now()]);
    Capture::factory()->create(['user_id' => $otherUser->id, 'telegram_group_id' => $group->id, 'captured_at' => now()]);

    Livewire::actingAs($user)
        ->test(Recap::class)
        ->assertSet('summary.total', 1);
});

test('beralih ke tampilan bulanan mengubah label periode', function () {
    $user = User::factory()->create();

    $component = Livewire::actingAs($user)->test(Recap::class);

    $component->call('usePeriodType', 'month');

    expect($component->get('periodType'))->toBe('month');
});

test('navigasi periode berikutnya dan sebelumnya menggeser tanggal acuan', function () {
    $user = User::factory()->create();

    $component = Livewire::actingAs($user)
        ->test(Recap::class)
        ->set('anchorDate', '2026-07-16')
        ->set('periodType', 'week');

    $component->call('nextPeriod');
    expect($component->get('anchorDate'))->toBe('2026-07-23');

    $component->call('previousPeriod')->call('previousPeriod');
    expect($component->get('anchorDate'))->toBe('2026-07-09');
});
