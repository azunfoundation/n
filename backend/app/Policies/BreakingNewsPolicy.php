<?php

namespace App\Policies;

use App\Models\BreakingNews;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BreakingNewsPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->role === 'admin' || $user->role === 'reporter';
    }

    public function view(User $user, BreakingNews $breakingNews)
    {
        return $user->role === 'admin' || $breakingNews->user_id === $user->id;
    }

    public function create(User $user)
    {
        return $user->role === 'admin' || $user->role === 'reporter';
    }

    public function update(User $user, BreakingNews $breakingNews)
    {
        return $user->role === 'admin' || $breakingNews->user_id === $user->id;
    }

    public function delete(User $user, BreakingNews $breakingNews)
    {
        return $user->role === 'admin' || $breakingNews->user_id === $user->id;
    }
}
