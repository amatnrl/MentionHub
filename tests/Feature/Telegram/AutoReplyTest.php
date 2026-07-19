<?php

use App\Jobs\ProcessIncomingMessage;
use App\Models\Capture;
use App\Models\Keyword;
use App\Models\Message;
use App\Models\TelegramGroup;
use App\Models\User;
use App\Services\Telegram\GroupReplySender;
use Telegram\Bot\Exceptions\TelegramSDKException;

test('balasan otomatis terkirim saat kata kunci dan tag sama-sama cocok', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => 'moban',
        'is_mention' => false,
        'auto_reply_tag' => 'amatnrl',
        'auto_reply_text' => 'siap wait om',
    ]);

    $this->mock(GroupReplySender::class, function ($mock) use ($group) {
        $mock->shouldReceive('send')
            ->once()
            ->withArgs(fn ($sentGroup, $replyTo, $text) => $sentGroup->is($group)
                && $replyTo === 1
                && $text === 'siap wait om')
            ->andReturn(999);
    });

    $text = 'moban tolong dicek @amatnrl';

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'message_id' => 1,
            'text' => $text,
            'entities' => [mentionEntity($text, '@amatnrl')],
            'chat' => ['id' => $group->chat_id],
        ],
    ]));

    $capture = Capture::query()->where('user_id', $user->id)->sole();
    $autoReply = $capture->messages()->where('is_auto_reply', true)->first();

    expect($autoReply)->not->toBeNull()
        ->and($autoReply->text)->toBe('siap wait om')
        ->and($autoReply->tg_message_id)->toBe(999);
});

test('balasan otomatis terkirim tanpa syarat tag kalau tag tidak diisi', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => 'moban',
        'is_mention' => false,
        'auto_reply_tag' => null,
        'auto_reply_text' => 'siap wait om',
    ]);

    $this->mock(GroupReplySender::class, fn ($mock) => $mock->shouldReceive('send')->once()->andReturn(1));

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => ['message_id' => 1, 'text' => 'moban dulu ya', 'chat' => ['id' => $group->chat_id]],
    ]));

    expect(Message::query()->where('is_auto_reply', true)->count())->toBe(1);
});

test('balasan otomatis tidak terkirim kalau tag wajib tidak ada di pesan', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => 'moban',
        'is_mention' => false,
        'auto_reply_tag' => 'amatnrl',
        'auto_reply_text' => 'siap wait om',
    ]);

    $this->mock(GroupReplySender::class, fn ($mock) => $mock->shouldNotReceive('send'));

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => ['message_id' => 1, 'text' => 'moban tanpa tag siapa pun', 'chat' => ['id' => $group->chat_id]],
    ]));

    expect(Capture::query()->where('user_id', $user->id)->exists())->toBeTrue()
        ->and(Message::query()->where('is_auto_reply', true)->count())->toBe(0);
});

test('hanya satu balasan otomatis terkirim meski beberapa user cocok di pesan yang sama', function () {
    $group = TelegramGroup::factory()->create();
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    Keyword::factory()->create([
        'user_id' => $userA->id,
        'term' => 'moban',
        'is_mention' => false,
        'auto_reply_text' => 'balasan A',
    ]);
    Keyword::factory()->create([
        'user_id' => $userB->id,
        'term' => 'moban',
        'is_mention' => false,
        'auto_reply_text' => 'balasan B',
    ]);

    $this->mock(GroupReplySender::class, fn ($mock) => $mock->shouldReceive('send')->once()->andReturn(1));

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => ['message_id' => 1, 'text' => 'moban ya', 'chat' => ['id' => $group->chat_id]],
    ]));

    expect(Message::query()->where('is_auto_reply', true)->count())->toBe(1);
});

test('pesan dari bot sendiri diabaikan sepenuhnya', function () {
    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'from' => ['id' => 1, 'is_bot' => true, 'first_name' => 'MentionHub Bot'],
            'text' => 'siap wait om',
            'chat' => ['id' => -1001112223344, 'title' => 'Grup Bot'],
        ],
    ]));

    expect(Capture::query()->count())->toBe(0)
        ->and(TelegramGroup::query()->count())->toBe(0);
});

test('kegagalan mengirim balasan otomatis tidak menggagalkan pemrosesan pesan', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => 'moban',
        'is_mention' => false,
        'auto_reply_text' => 'siap wait om',
    ]);

    $this->mock(GroupReplySender::class, function ($mock) {
        $mock->shouldReceive('send')->once()->andThrow(new TelegramSDKException('bot dikeluarkan'));
    });

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => ['message_id' => 1, 'text' => 'moban ya', 'chat' => ['id' => $group->chat_id]],
    ]));

    expect(Capture::query()->where('user_id', $user->id)->exists())->toBeTrue()
        ->and(Message::query()->where('is_auto_reply', true)->count())->toBe(0);
});
