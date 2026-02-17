<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => \Illuminate\Support\Facades\Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),
                Forms\Components\Select::make('role')
                    ->options(function () {
                        $roles = [
                            'admin' => 'Admin',
                            'reporter' => 'Reporter',
                            'user' => 'User',
                        ];
                        if (auth()->user()->role === 'super_admin') {
                            $roles['super_admin'] = 'Super Admin';
                        }
                        return $roles;
                    })
                    ->required()
                    ->default('user')
                    ->reactive(),

                Forms\Components\CheckboxList::make('permissions')
                    ->options([
                        'manage_ads' => 'Manage Ads',
                        'manage_zones' => 'Manage Ad Zones',
                        'manage_news' => 'Manage News Clips',
                        'manage_leads' => 'Manage Leads',
                        'manage_pages' => 'Manage Static Pages',
                        'manage_plans' => 'Manage Subscriptions',
                        'manage_regions' => 'Manage Regions',
                        'manage_settings' => 'Manage Site Settings',
                        'manage_users' => 'Manage Users',
                    ])
                    ->columns(2)
                    ->visible(fn (\Closure $get) => $get('role') !== 'admin'),
                
                Forms\Components\Section::make('Profile Details')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar')
                            ->image()
                            ->avatar()
                            ->directory('avatars'),
                        Forms\Components\TextInput::make('designation')
                            ->default('Reporter'),
                        Forms\Components\TextInput::make('phone')
                            ->tel(),
                        Forms\Components\Select::make('blood_group')
                            ->options([
                                'A+' => 'A+', 'A-' => 'A-',
                                'B+' => 'B+', 'B-' => 'B-',
                                'AB+' => 'AB+', 'AB-' => 'AB-',
                                'O+' => 'O+', 'O-' => 'O-',
                            ]),
                        Forms\Components\TextInput::make('id_number')
                            ->label('ID Number')
                            ->placeholder('PRESS-2026-XXX'),
                        Forms\Components\DatePicker::make('joined_at')
                            ->default(now()),
                    ])->columns(2)
                    ->visible(fn (\Closure $get) => $get('role') !== 'super_admin'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\BadgeColumn::make('role')
                    ->colors([
                        'danger' => 'super_admin',
                        'primary',
                        'success' => 'admin',
                        'warning' => 'reporter',
                        'secondary' => 'user',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'reporter' => 'Reporter',
                        'user' => 'User',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('print_id')
                    ->label('Print ID')
                    ->icon('heroicon-o-identification')
                    ->url(fn (User $record) => route('admin.users.print-id', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }    


    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->role !== 'super_admin') {
            $query->where('role', '!=', 'super_admin');
        }

        return $query;
    }
}
