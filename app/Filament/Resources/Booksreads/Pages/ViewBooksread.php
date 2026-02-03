<?php

namespace App\Filament\Resources\Booksreads\Pages;

use App\Filament\Resources\Booksreads\BooksreadResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBooksread extends ViewRecord
{
    protected static string $resource = BooksreadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
