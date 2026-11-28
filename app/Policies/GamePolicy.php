<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

class GamePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Game $game): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        //return $user->role === 'admin';
        return false;
    }

    public function update(User $user, Game $game): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Game $game): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Game $game): bool
    {
        return false;
    }

    public function forceDelete(User $user, Game $game): bool
    {
        return false;
    }
}