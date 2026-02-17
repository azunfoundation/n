<?php

namespace App\Policies;

class SiteSettingPolicy extends BasePermissionPolicy
{
    protected $permission = 'manage_settings';
}
