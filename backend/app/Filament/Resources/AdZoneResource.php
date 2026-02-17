<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdZoneResource\Pages;
use App\Filament\Resources\AdZoneResource\RelationManagers;
use App\Models\AdZone;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdZoneResource extends Resource
{
    protected static ?string $model = AdZone::class;

    protected static ?string $navigationIcon = 'heroicon-o-template';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\Textarea::make('description'),
                        Forms\Components\Select::make('placement')
                            ->options([
                                'home_header' => 'Home: Header (Top)',
                                'home_footer' => 'Home: Footer (Bottom)',
                                'reader_sidebar' => 'Reader: Sidebar (Drawer)',
                                'reader_top' => 'Reader: Top Bar',
                                'reader_bottom' => 'Reader: Bottom Bar',
                            ])
                            ->required(),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('width')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\TextInput::make('height')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\Toggle::make('is_active')
                                    ->default(true)
                                    ->inline(false),
                            ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('width'),
                Tables\Columns\TextColumn::make('height'),
                Tables\Columns\BooleanColumn::make('is_active'),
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
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdZones::route('/'),
            'create' => Pages\CreateAdZone::route('/create'),
            'edit' => Pages\EditAdZone::route('/{record}/edit'),
        ];
    }    
}
