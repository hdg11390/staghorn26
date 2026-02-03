<?php

namespace App\Filament\Resources\Depos\Pages;

use App\Filament\Resources\Depos\DeposResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDepos extends ViewRecord
{
    protected static string $resource = DeposResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
