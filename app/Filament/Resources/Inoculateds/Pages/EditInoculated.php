<?php

namespace App\Filament\Resources\Inoculateds\Pages;

use App\Filament\Resources\Inoculateds\InoculatedResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditInoculated extends EditRecord
{
    protected static string $resource = InoculatedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
