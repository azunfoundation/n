<?php

namespace App\Policies;

class LeadPolicy extends BasePermissionPolicy
{
    protected $permission = 'manage_leads';
}
