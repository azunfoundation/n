<?php

namespace App\Filament\Resources\EditionResource\Widgets;

use Closure;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Edition;

class ReporterActivity extends BaseWidget
{
    protected static ?int $sort = 2; // Order on dashboard

    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        // Show latest editions uploaded by Reporters
        return Edition::query()
            ->whereHas('user', function ($query) {
                $query->where('role', 'reporter');
            })
            ->latest()
            ->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')->label('Edition'),
            Tables\Columns\TextColumn::make('user.name')->label('Reporter'),
            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'published',
                    'danger' => 'rejected',
                ]),
            Tables\Columns\TextColumn::make('created_at')->since()->label('Uploaded'),
        ];
    }
}
