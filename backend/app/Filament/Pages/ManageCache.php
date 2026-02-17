<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Filament\Notifications\Notification;

class ManageCache extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-server'; // Changed to a server-like icon
    protected static ?string $navigationLabel = 'Manage Cache';
    protected static ?string $navigationGroup = 'System';
    protected static string $view = 'filament.pages.manage-cache';
    protected static ?int $navigationSort = 100;

    public function mount()
    {
        // Check access
        if (! auth()->user()->canAccessFilament() || auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function clearAllCache()
    {
        Artisan::call('optimize:clear');
        Notification::make()
            ->title('All Caches Cleared')
            ->success()
            ->send();
    }

    public function clearConfigCache()
    {
        Artisan::call('config:clear');
        Notification::make()
            ->title('Config Cache Cleared')
            ->success()
            ->send();
    }

    public function clearRouteCache()
    {
        Artisan::call('route:clear');
        Notification::make()
            ->title('Route Cache Cleared')
            ->success()
            ->send();
    }
    
    public function clearViewCache()
    {
        Artisan::call('view:clear');
        Notification::make()
            ->title('View Cache Cleared')
            ->success()
            ->send();
    }

    protected static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->role === 'admin';
    }
}
