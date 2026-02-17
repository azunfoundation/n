<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleClipResource\Pages;
use App\Filament\Resources\ArticleClipResource\RelationManagers;
use App\Models\ArticleClip;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ArticleClipResource extends Resource
{
    protected static ?string $model = ArticleClip::class;

    protected static ?string $navigationLabel = 'News Clips';
    protected static ?string $navigationIcon = 'heroicon-o-scissors';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->disabled(),
                Forms\Components\Textarea::make('description'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('article_url')->label('Image'),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('page.edition.name')->label('Edition'),
                Tables\Columns\TextColumn::make('page.page_number')->label('Page #'),
                Tables\Columns\TextColumn::make('views')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('view_public')
                     ->label('View Public')
                     ->icon('heroicon-o-external-link')
                     ->url(fn (ArticleClip $record) => env('FRONTEND_URL', 'http://localhost:3000') . "/article/{$record->slug}")
                     ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListArticleClips::route('/'),
            'create' => Pages\CreateArticleClip::route('/create'),
            'edit' => Pages\EditArticleClip::route('/{record}/edit'),
        ];
    }    
}
