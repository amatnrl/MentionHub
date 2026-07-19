<?php

use App\Models\Capture;
use App\Models\Message;
use App\Models\TelegramGroup;

test('telegram url memakai link publik jika grup punya username', function () {
    $group = TelegramGroup::factory()->create(['username' => 'grup_publik', 'chat_id' => -1001234567890]);
    $capture = Capture::factory()->create(['telegram_group_id' => $group->id]);
    $message = Message::factory()->trigger()->create(['capture_id' => $capture->id, 'tg_message_id' => 42]);

    expect($message->telegramUrl())->toBe('https://t.me/grup_publik/42');
});

test('telegram url memakai link internal untuk supergroup privat tanpa username', function () {
    $group = TelegramGroup::factory()->create(['username' => null, 'chat_id' => -1001234567890]);
    $capture = Capture::factory()->create(['telegram_group_id' => $group->id]);
    $message = Message::factory()->trigger()->create(['capture_id' => $capture->id, 'tg_message_id' => 42]);

    expect($message->telegramUrl())->toBe('https://t.me/c/1234567890/42');
});

test('telegram url kosong untuk grup dasar privat tanpa username', function () {
    $group = TelegramGroup::factory()->create(['username' => null, 'chat_id' => -123456789]);
    $capture = Capture::factory()->create(['telegram_group_id' => $group->id]);
    $message = Message::factory()->trigger()->create(['capture_id' => $capture->id, 'tg_message_id' => 42]);

    expect($message->telegramUrl())->toBeNull();
});

test('telegram url menerima grup yang sudah dimuat supaya tidak query ulang', function () {
    $group = TelegramGroup::factory()->make(['username' => 'grup_lain', 'chat_id' => -1009876543210]);
    $message = Message::factory()->trigger()->make(['tg_message_id' => 7]);

    expect($message->telegramUrl($group))->toBe('https://t.me/grup_lain/7');
});
