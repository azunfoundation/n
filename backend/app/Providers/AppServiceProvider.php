<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        \Filament\Facades\Filament::serving(function () {
            \Filament\Facades\Filament::registerStyles([
                asset('css/filament-theme.css'),
            ]);
            
            \Filament\Facades\Filament::registerNavigationItems([
                \Filament\Navigation\NavigationItem::make('View Live Site')
                    ->url(env('FRONTEND_URL', 'http://localhost:3000'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-external-link')
                    ->group('System')
                    ->sort(1),
            ]);
        });
    }
}
