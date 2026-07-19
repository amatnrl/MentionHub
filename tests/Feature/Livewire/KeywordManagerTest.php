<?php

use App\Livewire\KeywordManager;
use App\Models\Keyword;
use App\Models\TelegramGroup;
use App\Models\User;
use Livewire\Livewire;

test('tamu diarahkan ke login', function () {
    $this->get(route('keywords.index'))->assertRedirect(route('login'));
});

test('hanya menampilkan kata kunci milik user yang login', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $own = Keyword::factory()->create(['user_id' => $user->id]);
    Keyword::factory()->create(['user_id' => $otherUser->id]);

    $ids = Livewire::actingAs($user)->test(KeywordManager::class)->get('keywords')->pluck('id');

    expect($ids)->toHaveCount(1)->and($ids)->toContain($own->id);
});

test('user bisa membuat kata kunci baru beserta grup tertentu', function () {
    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Livewire::actingAs($user)
        ->test(KeywordManager::class)
        ->call('openCreateForm')
        ->set('term', '@budi')
        ->set('isMention', true)
        ->set('contextBefore', 5)
        ->set('selectedGroupIds', [$group->id])
        ->call('save')
        ->assertHasNoErrors();

    $keyword = Keyword::query()->where('user_id', $user->id)->sole();

    expect($keyword->term)->toBe('@budi')
        ->and($keyword->context_before)->toBe(5)
        ->and($keyword->telegramGroups->pluck('id')->all())->toBe([$group->id]);
});

test('kosongkan grup tertentu berarti berlaku untuk semua grup', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(KeywordManager::class)
        ->call('openCreateForm')
        ->set('term', 'urgent')
        ->call('save');

    $keyword = Keyword::query()->where('user_id', $user->id)->sole();

    expect($keyword->appliesToAllGroups())->toBeTrue();
});

test('validasi menolak kata kunci kosong', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(KeywordManager::class)
        ->call('openCreateForm')
        ->set('term', '')
        ->call('save')
        ->assertHasErrors(['term']);
});

test('user bisa mengubah dan menghapus kata kuncinya sendiri', function () {
    $user = User::factory()->create();
    $keyword = Keyword::factory()->create(['user_id' => $user->id, 'term' => 'lama']);

    Livewire::actingAs($user)
        ->test(KeywordManager::class)
        ->call('openEditForm', $keyword->id)
        ->set('term', 'baru')
        ->call('save');

    expect($keyword->fresh()->term)->toBe('baru');

    Livewire::actingAs($user)->test(KeywordManager::class)->call('delete', $keyword->id);

    expect(Keyword::query()->find($keyword->id))->toBeNull();
});

test('user bisa membuat kata kunci dengan balasan otomatis dan tag wajib', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(KeywordManager::class)
        ->call('openCreateForm')
        ->set('term', 'moban')
        ->set('autoReplyTag', 'amatnrl')
        ->set('autoReplyText', 'siap wait om')
        ->call('save')
        ->assertHasNoErrors();

    $keyword = Keyword::query()->where('user_id', $user->id)->sole();

    expect($keyword->auto_reply_tag)->toBe('amatnrl')
        ->and($keyword->auto_reply_text)->toBe('siap wait om')
        ->and($keyword->hasAutoReply())->toBeTrue();
});

test('validasi menolak tag wajib tanpa teks balasan otomatis', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(KeywordManager::class)
        ->call('openCreateForm')
        ->set('term', 'moban')
        ->set('autoReplyTag', 'amatnrl')
        ->set('autoReplyText', '')
        ->call('save')
        ->assertHasErrors(['autoReplyText']);
});

test('user tidak bisa mengubah atau menghapus kata kunci milik user lain', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $foreignKeyword = Keyword::factory()->create(['user_id' => $otherUser->id, 'term' => 'punya-orang-lain']);

    Livewire::actingAs($user)->test(KeywordManager::class)->call('delete', $foreignKeyword->id);
    expect(Keyword::query()->find($foreignKeyword->id))->not->toBeNull();

    Livewire::actingAs($user)->test(KeywordManager::class)->call('toggleActive', $foreignKeyword->id);
    expect($foreignKeyword->fresh()->is_active)->toBe($foreignKeyword->is_active);
});
