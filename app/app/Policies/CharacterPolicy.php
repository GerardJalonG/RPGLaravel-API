<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Character;

class CharacterPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Character $character): bool
    {
        return $user->isAdmin() || $character->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Character $character): bool
    {
        return $user->isAdmin() || $character->user_id === $user->id;
    }

    public function delete(User $user, Character $character): bool
    {
        return $user->isAdmin() || $character->user_id === $user->id;
    }
}
