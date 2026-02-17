<?php

namespace App\Policies;

class PlanPolicy extends BasePermissionPolicy
{
    protected $permission = 'manage_plans';
}
