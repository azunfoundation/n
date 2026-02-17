<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EditionResource\Pages;
use App\Filament\Resources\EditionResource\Widgets;
use App\Models\Edition;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class EditionResource extends Resource
{
    protected static ?string $model = Edition::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('region_id')
                    ->label('Region / District')
                    ->relationship('region', 'name')
                    ->required(),
                Forms\Components\DatePicker::make('publish_date')
                    ->required(),
                Forms\Components\FileUpload::make('pdf_path')
                    ->label('Upload ePaper PDF')
                    ->directory('editions/pdfs')
                    ->acceptedFileTypes(['application/pdf'])
                    ->required(),
                
                // Admin Only: Status Select
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'published' => 'Published',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->visible(fn () => auth()->user()->role === 'admin')
                    ->required(),

                // Hidden Status for Reporters (Always Pending)
                Forms\Components\Hidden::make('status')
                    ->default('pending')
                    ->visible(fn () => auth()->user()->role !== 'admin'),

                // Hidden User ID (Current User)
                Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('region.name')->label('Region')->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Uploaded By')
                    ->visible(fn () => auth()->user()->role === 'admin'),
                Tables\Columns\TextColumn::make('publish_date')->date()->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'published',
                        'danger' => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'published' => 'Published',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Edition $record): string => env('FRONTEND_URL', 'http://localhost:3000') . '/read?region=' . optional($record->region)->slug . '&date=' . $record->publish_date->format('Y-m-d'))
                    ->openUrlInNewTab()
                    ->color('success')
                    ->visible(fn (Edition $record) => $record->status === 'published' || auth()->user()->role === 'admin'),
                
                Tables\Actions\EditAction::make(),
                
                // Admin Approval Action
                Tables\Actions\Action::make('approve')
                    ->action(fn (Edition $record) => $record->update(['status' => 'published']))
                    ->requiresConfirmation()
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn (Edition $record) => auth()->user()->role === 'admin' && $record->status === 'pending'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getWidgets(): array
    {
        return [
            Widgets\ReporterActivity::class,
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEditions::route('/'),
            'create' => Pages\CreateEdition::route('/create'),
            'edit' => Pages\EditEdition::route('/{record}/edit'),
        ];
    }
}
