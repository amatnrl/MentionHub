<?php

use App\Jobs\ProcessIncomingMessage;
use App\Models\User;

test('kode tautan yang valid menautkan akun telegram user', function () {
    $user = User::factory()->create();
    $code = $user->generateTelegramLinkCode();

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'chat' => ['id' => 555444333, 'type' => 'private'],
            'from' => ['id' => 555444333, 'first_name' => 'Rina', 'username' => 'rina_ops'],
            'text' => "/tautkan {$code}",
            'entities' => [],
        ],
    ]));

    $user->refresh();

    expect($user->telegram_user_id)->toBe(555444333)
        ->and($user->telegram_username)->toBe('rina_ops')
        ->and($user->telegram_link_code)->toBeNull()
        ->and($user->isTelegramLinked())->toBeTrue();
});

test('kode tautan yang salah tidak menautkan siapapun', function () {
    $user = User::factory()->create();
    $user->generateTelegramLinkCode();

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'chat' => ['id' => 555444333, 'type' => 'private'],
            'from' => ['id' => 555444333, 'first_name' => 'Rina', 'username' => 'rina_ops'],
            'text' => '/tautkan 000000',
            'entities' => [],
        ],
    ]));

    expect($user->fresh()->telegram_user_id)->toBeNull();
});

test('kode tautan yang sudah kedaluwarsa ditolak', function () {
    $user = User::factory()->create();
    $code = $user->generateTelegramLinkCode();
    $user->forceFill(['telegram_link_code_expires_at' => now()->subMinute()])->save();

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'chat' => ['id' => 555444333, 'type' => 'private'],
            'from' => ['id' => 555444333, 'first_name' => 'Rina', 'username' => 'rina_ops'],
            'text' => "/tautkan {$code}",
            'entities' => [],
        ],
    ]));

    expect($user->fresh()->telegram_user_id)->toBeNull();
});
