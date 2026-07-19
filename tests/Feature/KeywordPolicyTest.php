<?php

use App\Models\Keyword;
use App\Models\User;

test('user can manage their own keyword', function () {
    $user = User::factory()->create();
    $keyword = Keyword::factory()->for($user)->create();

    expect($user->can('view', $keyword))->toBeTrue()
        ->and($user->can('update', $keyword))->toBeTrue()
        ->and($user->can('delete', $keyword))->toBeTrue();
});

test('user cannot manage another users keyword', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $keyword = Keyword::factory()->for($owner)->create();

    expect($otherUser->can('view', $keyword))->toBeFalse()
        ->and($otherUser->can('update', $keyword))->toBeFalse()
        ->and($otherUser->can('delete', $keyword))->toBeFalse();
});
