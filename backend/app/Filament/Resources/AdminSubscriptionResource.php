<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminSubscriptionResource\Pages;
use App\Models\AdminSubscription;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class AdminSubscriptionResource extends Resource
{
    protected static ?string $model = AdminSubscription::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationGroup = 'SaaS Management';
    
    // Only show to super_admin
    protected static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->role === 'super_admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'email') // Use email for searchability
                    ->label('Admin User')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Forms\Components\TextInput::make('plan_name')
                    ->label('Plan Name')
                    ->required()
                    ->placeholder('Monthly Plan')
                    ->datalist(['Monthly', 'Quarterly', 'Yearly']),
                    
                Forms\Components\TextInput::make('amount')
                    ->label('Amount (INR)')
                    ->numeric()
                    ->required()
                    ->prefix('₹'),
                    
                Forms\Components\DatePicker::make('start_date')
                    ->required(),
                    
                Forms\Components\DatePicker::make('end_date')
                    ->required()
                    ->after('start_date'),
                    
                Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'expired' => 'Expired',
                        'pending' => 'Pending',
                    ])
                    ->default('active')
                    ->required(),
                    
                Forms\Components\TextInput::make('payment_id')
                    ->label('Payment ID (Optional)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('Admin'),
                Tables\Columns\TextColumn::make('plan_name')->sortable(),
                Tables\Columns\TextColumn::make('amount')->money('inr'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'expired',
                        'warning' => 'pending',
                    ]),
                Tables\Columns\TextColumn::make('end_date')->date()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminSubscriptions::route('/'),
            'create' => Pages\CreateAdminSubscription::route('/create'),
            'edit' => Pages\EditAdminSubscription::route('/{record}/edit'),
        ];
    }
}
