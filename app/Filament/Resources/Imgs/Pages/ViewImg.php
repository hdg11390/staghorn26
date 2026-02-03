<?php

namespace App\Filament\Resources\Imgs\Pages;

use App\Filament\Resources\Imgs\ImgResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewImg extends ViewRecord
{
    protected static string $resource = ImgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
