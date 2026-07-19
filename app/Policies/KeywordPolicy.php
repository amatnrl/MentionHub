<?php

namespace App\Policies;

use App\Models\Keyword;
use App\Models\User;

class KeywordPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Keyword $keyword): bool
    {
        return $user->id === $keyword->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Keyword $keyword): bool
    {
        return $user->id === $keyword->user_id;
    }

    public function delete(User $user, Keyword $keyword): bool
    {
        return $user->id === $keyword->user_id;
    }
}
