<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\AdminSubscription;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class AccountStatement extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-list';
    
    protected static ?string $navigationLabel = 'Account Statement';
    
    protected static ?string $navigationGroup = 'Subscription';

    protected static string $view = 'filament.pages.account-statement';
    
    protected static ?int $navigationSort = 2;

    protected function getTableQuery(): Builder
    {
        return AdminSubscription::query()
            ->where('user_id', auth()->id())
            ->latest();
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('created_at')
                ->label('Date')
                ->date(),
            Tables\Columns\TextColumn::make('payment_id')
                ->label('Transaction ID')
                ->default('MANUAL'),
            Tables\Columns\TextColumn::make('plan_name')
                ->label('Service/Plan'),
            Tables\Columns\TextColumn::make('amount')
                ->money('inr'),
            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'success' => 'active',
                    'danger' => 'expired',
                    'warning' => 'pending',
                ]),
            Tables\Columns\TextColumn::make('end_date')
                ->label('Next Renewal')
                ->date(),
        ];
    }
}
