<?php

use App\Livewire\Settings;
use App\Models\BotSetting;
use App\Models\User;
use Livewire\Livewire;

test('tamu diarahkan ke login', function () {
    $this->get(route('settings'))->assertRedirect(route('login'));
});

test('toggle notifikasi dm langsung tersimpan', function () {
    $user = User::factory()->create(['telegram_dm_notifications_enabled' => false]);

    Livewire::actingAs($user)
        ->test(Settings::class)
        ->set('notifDm', true);

    expect($user->fresh()->telegram_dm_notifications_enabled)->toBeTrue();
});

test('user bisa membuat kode tautan telegram', function () {
    $user = User::factory()->create();

    $component = Livewire::actingAs($user)
        ->test(Settings::class)
        ->call('generateLinkCode');

    $code = $component->get('linkCode');

    expect($code)->not->toBeNull()
        ->and($user->fresh()->telegram_link_code)->toBe($code);
});

test('user bisa memutuskan tautan telegram', function () {
    $user = User::factory()->create([
        'telegram_user_id' => 12345,
        'telegram_username' => 'budi_s',
    ]);

    Livewire::actingAs($user)->test(Settings::class)->call('unlinkTelegram');

    expect($user->fresh()->telegram_user_id)->toBeNull();
});

test('bagian token bot hanya tampil untuk admin', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    Livewire::actingAs($user)
        ->test(Settings::class)
        ->assertDontSee('Token Bot');

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Livewire::actingAs($admin)
        ->test(Settings::class)
        ->assertSee('Token Bot');
});

test('admin bisa menyimpan token bot baru', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Livewire::actingAs($admin)
        ->test(Settings::class)
        ->set('botTokenInput', '123456:rahasia-token')
        ->call('saveBotToken');

    expect(BotSetting::activeToken())->toBe('123456:rahasia-token');
});

test('user biasa tidak bisa menyimpan token bot walau memanggil metode langsung', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    Livewire::actingAs($user)
        ->test(Settings::class)
        ->set('botTokenInput', '123456:token-jahat')
        ->call('saveBotToken')
        ->assertForbidden();

    expect(BotSetting::activeToken())->not->toBe('123456:token-jahat');
});

test('user biasa tidak bisa memicu uji koneksi walau memanggil metode langsung', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    Livewire::actingAs($user)
        ->test(Settings::class)
        ->call('testConnection')
        ->assertForbidden();
});
