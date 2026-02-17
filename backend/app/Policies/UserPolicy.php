<?php

namespace App\Policies;

class UserPolicy extends BasePermissionPolicy
{
    protected $permission = 'manage_users';
}
