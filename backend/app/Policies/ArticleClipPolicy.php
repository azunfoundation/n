<?php

namespace App\Policies;

class ArticleClipPolicy extends BasePermissionPolicy
{
    protected $permission = 'manage_news';
}
