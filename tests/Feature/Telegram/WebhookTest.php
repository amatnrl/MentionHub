<?php

use App\Jobs\ProcessIncomingMessage;
use App\Models\BotSetting;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Route;

test('webhook menolak request tanpa secret token yang valid', function () {
    BotSetting::current()->update(['webhook_secret' => 'rahasia-benar']);

    $this->postJson('/api/telegram/webhook', ['update_id' => 1])
        ->assertForbidden();

    $this->postJson('/api/telegram/webhook', ['update_id' => 1], [
        'X-Telegram-Bot-Api-Secret-Token' => 'rahasia-salah',
    ])->assertForbidden();
});

test('webhook menolak semua request ketika belum ada secret yang dikonfigurasi', function () {
    $this->postJson('/api/telegram/webhook', ['update_id' => 1])
        ->assertForbidden();
});

test('webhook menerima update dengan secret token valid dan mengantrekan job dengan cepat', function () {
    Bus::fake();

    BotSetting::current()->update(['webhook_secret' => 'rahasia-benar']);

    $response = $this->postJson('/api/telegram/webhook', telegramUpdate(), [
        'X-Telegram-Bot-Api-Secret-Token' => 'rahasia-benar',
    ]);

    $response->assertOk()->assertJson(['ok' => true]);

    Bus::assertDispatched(ProcessIncomingMessage::class);
});

test('webhook dibatasi laju permintaannya', function () {
    $middleware = Route::getRoutes()->getByName('telegram.webhook')->middleware();

    expect($middleware)->toContain('throttle:telegram-webhook');
});

test('permintaan melebihi batas laju ditolak dengan status 429', function () {
    BotSetting::current()->update(['webhook_secret' => 'rahasia-benar']);

    for ($i = 0; $i < 120; $i++) {
        $this->postJson('/api/telegram/webhook', ['update_id' => $i], [
            'X-Telegram-Bot-Api-Secret-Token' => 'rahasia-benar',
        ]);
    }

    $this->postJson('/api/telegram/webhook', ['update_id' => 999], [
        'X-Telegram-Bot-Api-Secret-Token' => 'rahasia-benar',
    ])->assertStatus(429);
});
