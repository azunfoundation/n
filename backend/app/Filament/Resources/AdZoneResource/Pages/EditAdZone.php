<?php

namespace App\Filament\Resources\AdZoneResource\Pages;

use App\Filament\Resources\AdZoneResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdZone extends EditRecord
{
    protected static string $resource = AdZoneResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
