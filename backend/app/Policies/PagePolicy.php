<?php

namespace App\Policies;

class PagePolicy extends BasePermissionPolicy
{
    protected $permission = 'manage_pages';
}
