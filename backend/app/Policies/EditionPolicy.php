<?php

namespace App\Policies;

use App\Models\Edition;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EditionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function before(User $user, $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return $user->role === 'reporter';
    }

    public function view(User $user, Edition $edition)
    {
        return $user->role === 'reporter' && $edition->user_id === $user->id;
    }

    public function create(User $user)
    {
        return $user->role === 'reporter';
    }

    public function update(User $user, Edition $edition)
    {
        // Reporter can only update their own PENDING editions
        return $user->role === 'reporter' && $edition->user_id === $user->id && $edition->status === 'pending';
    }

    public function delete(User $user, Edition $edition)
    {
         // Reporter can only delete their own PENDING editions
         return $user->role === 'reporter' && $edition->user_id === $user->id && $edition->status === 'pending';
    }

    public function restore(User $user, Edition $edition)
    {
        return false;
    }

    public function forceDelete(User $user, Edition $edition)
    {
        return false;
    }
}
