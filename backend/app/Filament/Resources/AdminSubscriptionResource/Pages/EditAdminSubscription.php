<?php

namespace App\Filament\Resources\AdminSubscriptionResource\Pages;

use App\Filament\Resources\AdminSubscriptionResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminSubscription extends EditRecord
{
    protected static string $resource = AdminSubscriptionResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
