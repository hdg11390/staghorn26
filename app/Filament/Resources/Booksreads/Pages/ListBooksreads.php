<?php

namespace App\Filament\Resources\Booksreads\Pages;

use App\Filament\Resources\Booksreads\BooksreadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBooksreads extends ListRecords
{
    protected static string $resource = BooksreadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
