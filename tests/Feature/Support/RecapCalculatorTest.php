<?php

use App\Models\Capture;
use App\Models\TelegramGroup;
use App\Models\User;
use App\Support\RecapCalculator;

test('rentang mingguan mencakup seluruh minggu dari tanggal acuan', function () {
    [$start, $end] = RecapCalculator::dateRange('week', '2026-07-16');

    expect($start->toDateString())->toBe('2026-07-13')
        ->and($end->toDateString())->toBe('2026-07-19');
});

test('rentang bulanan mencakup seluruh bulan dari tanggal acuan', function () {
    [$start, $end] = RecapCalculator::dateRange('month', '2026-07-16');

    expect($start->toDateString())->toBe('2026-07-01')
        ->and($end->toDateString())->toBe('2026-07-31');
});

test('ringkasan menghitung total dan pengelompokan per grup & kata kunci', function () {
    $user = User::factory()->create();
    $groupA = TelegramGroup::factory()->create(['title' => 'Tim Operasional']);
    $groupB = TelegramGroup::factory()->create(['title' => 'Diskusi Umum']);

    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $groupA->id,
        'matched_keywords' => ['@rina_ops'],
        'captured_at' => '2026-07-15 10:00:00',
    ]);
    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $groupA->id,
        'matched_keywords' => ['@rina_ops', 'urgent'],
        'captured_at' => '2026-07-16 10:00:00',
    ]);
    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $groupB->id,
        'matched_keywords' => ['urgent'],
        'captured_at' => '2026-07-17 10:00:00',
    ]);

    // di luar rentang minggu ini, tidak boleh ikut terhitung
    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $groupB->id,
        'matched_keywords' => ['urgent'],
        'captured_at' => '2026-06-01 10:00:00',
    ]);

    $summary = RecapCalculator::summarize($user->id, 'week', '2026-07-16');

    expect($summary['total'])->toBe(3)
        ->and($summary['per_group']['Tim Operasional'])->toBe(2)
        ->and($summary['per_group']['Diskusi Umum'])->toBe(1)
        ->and($summary['per_keyword']['@rina_ops'])->toBe(2)
        ->and($summary['per_keyword']['urgent'])->toBe(2);
});

test('ringkasan hanya menghitung tangkapan milik user yang diminta', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $group = TelegramGroup::factory()->create();

    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $group->id,
        'captured_at' => now(),
    ]);
    Capture::factory()->create([
        'user_id' => $otherUser->id,
        'telegram_group_id' => $group->id,
        'captured_at' => now(),
    ]);

    $summary = RecapCalculator::summarize($user->id, 'week', now()->toDateString());

    expect($summary['total'])->toBe(1);
});
