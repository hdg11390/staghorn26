<?php

namespace App\Filament\Resources\Inoculateds\Pages;

use App\Filament\Resources\Inoculateds\InoculatedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInoculateds extends ListRecords
{
    protected static string $resource = InoculatedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
