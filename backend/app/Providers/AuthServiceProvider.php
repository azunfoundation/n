<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        'App\Models\Edition' => 'App\Policies\EditionPolicy',
        'App\Models\User' => 'App\Policies\UserPolicy',
        'App\Models\Ad' => 'App\Policies\AdPolicy',
        'App\Models\AdZone' => 'App\Policies\AdZonePolicy',
        'App\Models\ArticleClip' => 'App\Policies\ArticleClipPolicy',
        'App\Models\Lead' => 'App\Policies\LeadPolicy',
        'App\Models\Page' => 'App\Policies\PagePolicy',
        'App\Models\Plan' => 'App\Policies\PlanPolicy',
        'App\Models\Region' => 'App\Policies\RegionPolicy',
        'App\Models\SiteSetting' => 'App\Policies\SiteSettingPolicy',
        'App\Models\BreakingNews' => 'App\Policies\BreakingNewsPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
