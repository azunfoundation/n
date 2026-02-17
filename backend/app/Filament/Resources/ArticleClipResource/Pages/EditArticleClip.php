<?php

namespace App\Filament\Resources\ArticleClipResource\Pages;

use App\Filament\Resources\ArticleClipResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArticleClip extends EditRecord
{
    protected static string $resource = ArticleClipResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
