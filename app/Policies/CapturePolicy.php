<?php

namespace App\Policies;

use App\Models\Capture;
use App\Models\User;

class CapturePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Capture $capture): bool
    {
        return $user->id === $capture->user_id;
    }

    public function update(User $user, Capture $capture): bool
    {
        return $user->id === $capture->user_id;
    }

    public function delete(User $user, Capture $capture): bool
    {
        return $user->id === $capture->user_id;
    }
}
