<?php

use App\Models\Capture;
use App\Models\User;

test('user can view their own capture', function () {
    $user = User::factory()->create();
    $capture = Capture::factory()->for($user)->create();

    expect($user->can('view', $capture))->toBeTrue()
        ->and($user->can('update', $capture))->toBeTrue()
        ->and($user->can('delete', $capture))->toBeTrue();
});

test('user cannot view another users capture', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $capture = Capture::factory()->for($owner)->create();

    expect($otherUser->can('view', $capture))->toBeFalse()
        ->and($otherUser->can('update', $capture))->toBeFalse()
        ->and($otherUser->can('delete', $capture))->toBeFalse();
});
