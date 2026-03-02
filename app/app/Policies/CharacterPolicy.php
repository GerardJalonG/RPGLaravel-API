<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Character;
use Illuminate\Auth\Access\HandlesAuthorization;

class CharacterPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    public function view(User $user, Character $character)
    {
        return $user->id === $character->user_id;
    }

    public function update(User $user, Character $character)
    {
        return $user->id === $character->user_id;
    }

    public function delete(User $user, Character $character)
    {
        return $user->id === $character->user_id;
    }
}
