<?php

use App\Livewire\CaptureList;
use App\Models\Capture;
use App\Models\Message;
use App\Models\TelegramGroup;
use App\Models\User;
use App\Services\Telegram\GroupReplySender;
use Livewire\Livewire;
use Telegram\Bot\Exceptions\TelegramSDKException;

test('tamu diarahkan ke login', function () {
    $this->get(route('captures.index'))->assertRedirect(route('login'));
});

test('hanya menampilkan tangkapan milik user yang login', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $own = Capture::factory()->create(['user_id' => $user->id]);
    $foreign = Capture::factory()->create(['user_id' => $otherUser->id]);

    $component = Livewire::actingAs($user)->test(CaptureList::class);

    $ids = $component->get('captures')->pluck('id');

    expect($ids)->toContain($own->id)
        ->and($ids)->not->toContain($foreign->id);
});

test('filter status menyaring daftar tangkapan', function () {
    $user = User::factory()->create();

    $unread = Capture::factory()->create(['user_id' => $user->id, 'status' => Capture::STATUS_UNREAD]);
    $archived = Capture::factory()->create(['user_id' => $user->id, 'status' => Capture::STATUS_ARCHIVED]);

    $ids = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->set('status', 'archived')
        ->get('captures')
        ->pluck('id');

    expect($ids)->toContain($archived->id)
        ->and($ids)->not->toContain($unread->id);
});

test('pencarian menyaring berdasarkan isi pesan', function () {
    $user = User::factory()->create();

    $capture = Capture::factory()->create(['user_id' => $user->id]);
    Message::factory()->trigger()->create(['capture_id' => $capture->id, 'text' => 'tolong approval invoice ini']);

    $lain = Capture::factory()->create(['user_id' => $user->id]);
    Message::factory()->trigger()->create(['capture_id' => $lain->id, 'text' => 'rapat jam 3 sore']);

    $ids = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->set('search', 'invoice')
        ->get('captures')
        ->pluck('id');

    expect($ids)->toContain($capture->id)
        ->and($ids)->not->toContain($lain->id);
});

test('pencarian tidak menampilkan hasil milik user lain meski kata cocok', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $foreignCapture = Capture::factory()->create(['user_id' => $otherUser->id]);
    Message::factory()->trigger()->create(['capture_id' => $foreignCapture->id, 'text' => 'invoice rahasia milik orang lain']);

    $ids = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->set('search', 'invoice')
        ->get('captures')
        ->pluck('id');

    expect($ids)->not->toContain($foreignCapture->id);
});

test('tandai dibaca mengubah status tangkapan', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id, 'status' => Capture::STATUS_UNREAD]);

    Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->call('markRead', $capture->id);

    expect($capture->fresh()->status)->toBe(Capture::STATUS_READ);
});

test('beri bintang membalik status is_starred', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id, 'is_starred' => false]);

    Livewire::actingAs($user)->test(CaptureList::class)->call('toggleStar', $capture->id);
    expect($capture->fresh()->is_starred)->toBeTrue();

    Livewire::actingAs($user)->test(CaptureList::class)->call('toggleStar', $capture->id);
    expect($capture->fresh()->is_starred)->toBeFalse();
});

test('arsipkan mengubah status menjadi archived', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id, 'status' => Capture::STATUS_UNREAD]);

    Livewire::actingAs($user)->test(CaptureList::class)->call('archive', $capture->id);

    expect($capture->fresh()->status)->toBe(Capture::STATUS_ARCHIVED);
});

test('catatan pribadi tersimpan', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id]);

    Livewire::actingAs($user)->test(CaptureList::class)->call('saveNote', $capture->id, 'sudah ditindaklanjuti');

    expect($capture->fresh()->note)->toBe('sudah ditindaklanjuti');
});

test('blur kolom catatan tanpa mengetik apa pun (nilai null dari Alpine) tidak error', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id, 'note' => null]);

    Livewire::actingAs($user)->test(CaptureList::class)->call('saveNote', $capture->id, null);

    expect($capture->fresh()->note)->toBeNull();
});

test('tandai semua dibaca hanya memengaruhi tangkapan yang cocok filter', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();
    $otherGroup = TelegramGroup::factory()->create();

    $inGroup = Capture::factory()->create(['user_id' => $user->id, 'telegram_group_id' => $group->id, 'status' => Capture::STATUS_UNREAD]);
    $inOtherGroup = Capture::factory()->create(['user_id' => $user->id, 'telegram_group_id' => $otherGroup->id, 'status' => Capture::STATUS_UNREAD]);

    Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->set('groupId', $group->id)
        ->call('markAllAsRead');

    expect($inGroup->fresh()->status)->toBe(Capture::STATUS_READ)
        ->and($inOtherGroup->fresh()->status)->toBe(Capture::STATUS_UNREAD);
});

test('arsipkan terpilih hanya mengarsipkan id yang dicentang', function () {
    $user = User::factory()->create();

    $selected = Capture::factory()->create(['user_id' => $user->id, 'status' => Capture::STATUS_UNREAD]);
    $notSelected = Capture::factory()->create(['user_id' => $user->id, 'status' => Capture::STATUS_UNREAD]);

    Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->set('selected', [$selected->id])
        ->call('archiveSelected');

    expect($selected->fresh()->status)->toBe(Capture::STATUS_ARCHIVED)
        ->and($notSelected->fresh()->status)->toBe(Capture::STATUS_UNREAD);
});

test('user tidak bisa mengubah tangkapan milik user lain', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $foreignCapture = Capture::factory()->create(['user_id' => $otherUser->id, 'status' => Capture::STATUS_UNREAD]);

    Livewire::actingAs($user)->test(CaptureList::class)->call('markRead', $foreignCapture->id);

    expect($foreignCapture->fresh()->status)->toBe(Capture::STATUS_UNREAD);
});

test('balasan berhasil dikirim dan tersimpan sebagai pesan di thread', function () {
    $user = User::factory()->create(['name' => 'Rina']);
    $group = TelegramGroup::factory()->create(['is_active' => true]);
    $capture = Capture::factory()->create(['user_id' => $user->id, 'telegram_group_id' => $group->id]);
    Message::factory()->trigger()->create(['capture_id' => $capture->id, 'tg_message_id' => 555]);

    $this->mock(GroupReplySender::class, function ($mock) use ($group) {
        $mock->shouldReceive('send')
            ->once()
            ->withArgs(fn ($sentGroup, $replyTo, $text) => $sentGroup->is($group)
                && $replyTo === 555
                && $text === 'siap saya tindaklanjuti')
            ->andReturn(999);
    });

    $result = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->call('sendReply', $capture->id, 'siap saya tindaklanjuti');

    expect($result->get('replyErrors')[$capture->id] ?? null)->toBeNull();

    $reply = $capture->fresh()->messages()->whereNotNull('sent_by_user_id')->first();
    expect($reply)->not->toBeNull()
        ->and($reply->text)->toBe('siap saya tindaklanjuti')
        ->and($reply->tg_message_id)->toBe(999)
        ->and($reply->sent_by_user_id)->toBe($user->id);
});

test('user tidak bisa membalas tangkapan milik user lain', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $foreignCapture = Capture::factory()->create(['user_id' => $otherUser->id]);
    Message::factory()->trigger()->create(['capture_id' => $foreignCapture->id]);

    $this->mock(GroupReplySender::class, function ($mock) {
        $mock->shouldNotReceive('send');
    });

    Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->call('sendReply', $foreignCapture->id, 'coba balas')
        ->assertForbidden();
});

test('balasan kosong ditolak tanpa mengirim ke telegram', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id]);
    Message::factory()->trigger()->create(['capture_id' => $capture->id]);

    $this->mock(GroupReplySender::class, function ($mock) {
        $mock->shouldNotReceive('send');
    });

    $result = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->call('sendReply', $capture->id, '   ');

    expect($result->get('replyErrors')[$capture->id])->not->toBeNull();
});

test('balasan ditolak jika grup sudah dinonaktifkan', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create(['is_active' => false]);
    $capture = Capture::factory()->create(['user_id' => $user->id, 'telegram_group_id' => $group->id]);
    Message::factory()->trigger()->create(['capture_id' => $capture->id]);

    $this->mock(GroupReplySender::class, function ($mock) {
        $mock->shouldNotReceive('send');
    });

    $result = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->call('sendReply', $capture->id, 'balasan');

    expect($result->get('replyErrors')[$capture->id])->toContain('dinonaktifkan');
});

test('kegagalan telegram saat kirim balasan ditampilkan sebagai error, pesan tidak tersimpan', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id]);
    Message::factory()->trigger()->create(['capture_id' => $capture->id]);

    $this->mock(GroupReplySender::class, function ($mock) {
        $mock->shouldReceive('send')->once()->andThrow(new TelegramSDKException('bot dikeluarkan dari grup'));
    });

    $result = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->call('sendReply', $capture->id, 'balasan');

    expect($result->get('replyErrors')[$capture->id])->toContain('bot dikeluarkan dari grup')
        ->and($capture->fresh()->messages()->whereNotNull('sent_by_user_id')->count())->toBe(0);
});

test('rate limit membatasi jumlah balasan per menit', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->create(['user_id' => $user->id]);
    Message::factory()->trigger()->create(['capture_id' => $capture->id]);

    $this->mock(GroupReplySender::class, function ($mock) {
        $mock->shouldReceive('send')->times(20)->andReturn(1);
    });

    $component = Livewire::actingAs($user)->test(CaptureList::class);

    for ($i = 0; $i < 20; $i++) {
        $component->call('sendReply', $capture->id, "balasan ke-{$i}");
    }

    $result = $component->call('sendReply', $capture->id, 'balasan ke-21');

    expect($result->get('replyErrors')[$capture->id])->toContain('Terlalu banyak');
});

test('tab grup diurutkan dari unread terbaru dulu baru tangkapan terakhir', function () {
    $user = User::factory()->create();

    $groupUnreadLama = TelegramGroup::factory()->create(['title' => 'Grup Unread Lama']);
    $groupUnreadBaru = TelegramGroup::factory()->create(['title' => 'Grup Unread Baru']);
    $groupNoUnread = TelegramGroup::factory()->create(['title' => 'Grup Tanpa Unread']);

    Capture::factory()->create([
        'user_id' => $user->id, 'telegram_group_id' => $groupUnreadLama->id,
        'status' => Capture::STATUS_UNREAD, 'captured_at' => now()->subHours(5),
    ]);
    Capture::factory()->create([
        'user_id' => $user->id, 'telegram_group_id' => $groupUnreadBaru->id,
        'status' => Capture::STATUS_UNREAD, 'captured_at' => now()->subHour(),
    ]);
    Capture::factory()->create([
        'user_id' => $user->id, 'telegram_group_id' => $groupNoUnread->id,
        'status' => Capture::STATUS_READ, 'captured_at' => now()->subMinutes(10),
    ]);

    $titles = Livewire::actingAs($user)
        ->test(CaptureList::class)
        ->get('groupTabs')
        ->pluck('title')
        ->all();

    expect($titles)->toBe(['Grup Unread Baru', 'Grup Unread Lama', 'Grup Tanpa Unread']);
});

test('deep link dari beranda mengatur tab grup dan memuat cukup data untuk menampilkan tangkapan tertentu', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    // 12 tangkapan lebih baru di grup lain supaya tangkapan target berada di luar perPage default (10)
    Capture::factory()->count(12)->create(['user_id' => $user->id, 'captured_at' => now()]);

    $target = Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $group->id,
        'captured_at' => now()->subHours(2),
    ]);

    $ids = Livewire::withQueryParams(['capture' => $target->id])
        ->actingAs($user)
        ->test(CaptureList::class)
        ->assertSet('groupId', $group->id)
        ->get('captures')
        ->pluck('id');

    expect($ids)->toContain($target->id);
});
