<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class AdminPricing extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-currency-rupee';
    
    protected static ?string $navigationLabel = 'Upgrade Plan';
    
    protected static ?string $navigationGroup = 'Subscription';

    protected static string $view = 'filament.pages.admin-pricing';
    
    protected static ?int $navigationSort = 1;

    public function mount()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            // maybe redirect or show different view?
            // For now, allow regular admins to see.
        }
    }
}
