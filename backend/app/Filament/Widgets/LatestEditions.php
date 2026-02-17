<?php

namespace App\Filament\Widgets;

use App\Models\Edition;
use Closure;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestEditions extends BaseWidget
{
    protected static ?int $sort = 1;
    
    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        $user = auth()->user();
        
        // If reporter, show ONLY their editions. If admin, show ALL.
        $query = Edition::query()->latest();

        if ($user->role === 'reporter') {
            $query->where('user_id', $user->id);
        }

        return $query->take(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('edition_name')
                ->label('Edition')
                ->searchable(),
                
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'published',
                    'danger' => 'rejected',
                ]),
                
            Tables\Columns\TextColumn::make('views')
                ->label('Views')
                ->sortable(),
                
            Tables\Columns\TextColumn::make('created_at')
                ->label('Submitted On')
                ->date(),
        ];
    }
}
