<?php

use App\Events\CaptureCreated;
use App\Jobs\ProcessIncomingMessage;
use App\Models\Capture;
use App\Models\Keyword;
use App\Models\TelegramGroup;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Redis;

test('20 pesan berurutan lalu pesan ke-21 mengandung mention menghasilkan capture dengan 3 konteks yang benar', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    Keyword::factory()->create([
        'user_id' => $owner->id,
        'term' => '@budi',
        'is_mention' => true,
        'context_before' => 3,
    ]);

    $chatId = -1009876543210;

    foreach (range(1, 20) as $i) {
        ProcessIncomingMessage::dispatch(telegramUpdate([
            'message' => [
                'message_id' => $i,
                'text' => "Pesan biasa ke-{$i}",
                'chat' => ['id' => $chatId],
            ],
        ]));
    }

    $triggerText = 'Tolong dicek ya @budi sebelum sore ini';

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'message_id' => 21,
            'text' => $triggerText,
            'entities' => [mentionEntity($triggerText, '@budi')],
            'chat' => ['id' => $chatId],
        ],
    ]));

    // (1) capture terbentuk untuk pemilik kata kunci
    $capture = Capture::query()->where('user_id', $owner->id)->sole();

    // (2) berisi tepat 3 pesan konteks + 1 pesan pemicu, urut sesuai waktu kirim
    $ordered = $capture->messages()->orderBy('sent_at')->get();

    expect($ordered)->toHaveCount(4)
        ->and($ordered->pluck('text')->all())->toBe([
            'Pesan biasa ke-18',
            'Pesan biasa ke-19',
            'Pesan biasa ke-20',
            $triggerText,
        ]);

    // (3) pesan pemicu bertanda is_trigger = true, sisanya false
    expect($ordered->pop()->is_trigger)->toBeTrue()
        ->and($ordered->every(fn ($m) => $m->is_trigger === false))->toBeTrue();

    // (4) user lain tidak melihat capture ini
    expect(Capture::query()->where('user_id', $otherUser->id)->count())->toBe(0);
});

test('satu pesan yang cocok banyak kata kunci milik user yang sama menghasilkan satu capture', function () {
    $user = User::factory()->create();

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => '@budi',
        'is_mention' => true,
        'context_before' => 1,
    ]);

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => 'urgent',
        'is_mention' => false,
        'match_type' => Keyword::MATCH_CONTAINS,
        'context_before' => 1,
    ]);

    $chatId = -1001112223334;
    $text = 'Ini urgent banget, tolong @budi cek sekarang';

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'message_id' => 1,
            'text' => $text,
            'entities' => [mentionEntity($text, '@budi')],
            'chat' => ['id' => $chatId],
        ],
    ]));

    expect(Capture::query()->where('user_id', $user->id)->count())->toBe(1);

    $capture = Capture::query()->where('user_id', $user->id)->sole();

    expect($capture->matched_keywords)->toEqualCanonicalizing(['@budi', 'urgent']);
});

test('grup baru otomatis terdaftar saat pesan pertama masuk', function () {
    $chatId = -1005556667778;

    expect(TelegramGroup::query()->where('chat_id', $chatId)->exists())->toBeFalse();

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => ['chat' => ['id' => $chatId, 'title' => 'Grup Baru', 'type' => 'group']],
    ]));

    $group = TelegramGroup::query()->where('chat_id', $chatId)->sole();

    expect($group->title)->toBe('Grup Baru')
        ->and($group->is_active)->toBeTrue();
});

test('capture yang terbentuk menyiarkan event CaptureCreated', function () {
    Event::fake([CaptureCreated::class]);

    $user = User::factory()->create();

    Keyword::factory()->create([
        'user_id' => $user->id,
        'term' => '@budi',
        'is_mention' => true,
        'context_before' => 1,
    ]);

    $chatId = -1009998887776;
    $text = 'Halo @budi tolong dicek';

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => [
            'message_id' => 1,
            'text' => $text,
            'entities' => [mentionEntity($text, '@budi')],
            'chat' => ['id' => $chatId],
        ],
    ]));

    $capture = Capture::query()->where('user_id', $user->id)->sole();

    Event::assertDispatched(CaptureCreated::class, fn (CaptureCreated $event) => $event->capture->is($capture));
});

test('grup yang dinonaktifkan admin tidak diproses', function () {
    $group = TelegramGroup::factory()->create(['is_active' => false]);

    ProcessIncomingMessage::dispatch(telegramUpdate([
        'message' => ['chat' => ['id' => $group->chat_id]],
    ]));

    expect(Capture::query()->count())->toBe(0)
        ->and(Redis::exists('buffer:group:'.$group->chat_id))->toBe(0);
});
