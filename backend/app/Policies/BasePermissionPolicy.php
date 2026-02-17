<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BasePermissionPolicy
{
    use HandlesAuthorization;

    protected $permission;

    public function viewAny(User $user)
    {
        return $this->check($user);
    }

    public function view(User $user, $model)
    {
        return $this->check($user);
    }

    public function create(User $user)
    {
        return $this->check($user);
    }

    public function update(User $user, $model)
    {
        return $this->check($user);
    }

    public function delete(User $user, $model)
    {
        return $this->check($user);
    }

    public function restore(User $user, $model)
    {
        return $this->check($user);
    }

    public function forceDelete(User $user, $model)
    {
        return $this->check($user);
    }

    protected function check(User $user)
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($this->permission && in_array($this->permission, $user->permissions ?? [])) {
            return true;
        }

        return false;
    }
}
