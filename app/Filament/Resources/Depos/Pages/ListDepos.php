<?php

namespace App\Filament\Resources\Depos\Pages;

use App\Filament\Resources\Depos\DeposResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDepos extends ListRecords
{
    protected static string $resource = DeposResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
