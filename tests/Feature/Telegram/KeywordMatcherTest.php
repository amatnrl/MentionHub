<?php

use App\Models\Keyword;
use App\Services\Telegram\IncomingMessage;
use App\Services\Telegram\KeywordMatcher;
use Illuminate\Support\Carbon;

function makeIncoming(string $text, array $entities = []): IncomingMessage
{
    return new IncomingMessage(
        chatId: -100123456,
        chatTitle: 'Grup Uji',
        chatUsername: 'grup_uji',
        chatType: 'supergroup',
        messageId: 1,
        senderName: 'Budi',
        senderUsername: 'budi_s',
        senderTgId: 111,
        senderIsBot: false,
        text: $text,
        entities: $entities,
        mediaType: null,
        mediaCaption: null,
        sentAt: Carbon::now(),
    );
}

test('tipe contains cocok tanpa peduli huruf besar/kecil secara default', function () {
    $keyword = Keyword::factory()->make([
        'term' => 'urgent',
        'match_type' => Keyword::MATCH_CONTAINS,
        'is_mention' => false,
        'case_sensitive' => false,
    ]);

    $matched = (new KeywordMatcher)->match(makeIncoming('Tolong ini URGENT ya'), collect([$keyword]));

    expect($matched)->toHaveCount(1);
});

test('tipe contains peka huruf ketika case_sensitive aktif', function () {
    $keyword = Keyword::factory()->make([
        'term' => 'urgent',
        'match_type' => Keyword::MATCH_CONTAINS,
        'is_mention' => false,
        'case_sensitive' => true,
    ]);

    $matched = (new KeywordMatcher)->match(makeIncoming('Tolong ini URGENT ya'), collect([$keyword]));

    expect($matched)->toHaveCount(0);
});

test('tipe kata utuh tidak cocok dengan substring di kata lain', function () {
    $keyword = Keyword::factory()->make([
        'term' => 'cek',
        'match_type' => Keyword::MATCH_WORD,
        'is_mention' => false,
        'case_sensitive' => false,
    ]);

    $noMatch = (new KeywordMatcher)->match(makeIncoming('Ada kejadian aneh cekatan sekali'), collect([$keyword]));
    $match = (new KeywordMatcher)->match(makeIncoming('Tolong di cek ya'), collect([$keyword]));

    expect($noMatch)->toHaveCount(0)
        ->and($match)->toHaveCount(1);
});

test('tipe persis sama mengharuskan seluruh pesan sama dengan kata kunci', function () {
    $keyword = Keyword::factory()->make([
        'term' => 'setuju',
        'match_type' => Keyword::MATCH_EXACT,
        'is_mention' => false,
        'case_sensitive' => false,
    ]);

    $noMatch = (new KeywordMatcher)->match(makeIncoming('saya setuju dengan itu'), collect([$keyword]));
    $match = (new KeywordMatcher)->match(makeIncoming('Setuju'), collect([$keyword]));

    expect($noMatch)->toHaveCount(0)
        ->and($match)->toHaveCount(1);
});

test('kata kunci mention cocok lewat entity telegram, bukan sekadar substring', function () {
    $keyword = Keyword::factory()->make(['term' => '@budi', 'is_mention' => true]);

    $textLain = 'tolong dicek ya @budi_senior sebelum sore';
    $noMatch = (new KeywordMatcher)->match(
        makeIncoming($textLain, [mentionEntity($textLain, '@budi_senior')]),
        collect([$keyword])
    );

    $textCocok = 'tolong dicek ya @budi sebelum sore';
    $match = (new KeywordMatcher)->match(
        makeIncoming($textCocok, [mentionEntity($textCocok, '@budi')]),
        collect([$keyword])
    );

    expect($noMatch)->toHaveCount(0)
        ->and($match)->toHaveCount(1);
});
