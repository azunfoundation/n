<?php

namespace App\Filament\Widgets;

use App\Models\Edition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class ReporterStatsOverview extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getCards(): array
    {
        $user = auth()->user();

        // If reporter, show ONLY their stats. If admin, show GLOBAL stats.
        $query = Edition::query();
        
        if ($user->role === 'reporter') {
            $query->where('user_id', $user->id);
        }

        $totalEditions = (clone $query)->count();
        $totalViews = (clone $query)->sum('views');
        $pendingApprovals = (clone $query)->where('status', 'pending')->count();

        return [
            Card::make('Total Editions', $totalEditions)
                ->description('Uploaded by you')
                ->descriptionIcon('heroicon-s-cloud-upload')
                ->color('primary'),
            
            Card::make('Total Views', number_format($totalViews))
                ->description('Reader engagement')
                ->descriptionIcon('heroicon-s-eye')
                ->color('success'),
            
            Card::make('Pending Approval', $pendingApprovals)
                ->description('Waiting for review')
                ->descriptionIcon('heroicon-s-clock')
                ->color('warning'),
        ];
    }
    
    public static function canView(): bool
    {
        // Visible to both, but data differs based on role
        return true; 
    }
}
