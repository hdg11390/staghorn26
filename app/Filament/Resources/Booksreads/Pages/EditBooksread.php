<?php

namespace App\Filament\Resources\Booksreads\Pages;

use App\Filament\Resources\Booksreads\BooksreadResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBooksread extends EditRecord
{
    protected static string $resource = BooksreadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
