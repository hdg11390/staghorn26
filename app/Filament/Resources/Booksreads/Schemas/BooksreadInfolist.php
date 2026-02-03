<?php

namespace App\Filament\Resources\Booksreads\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BooksreadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('published')
                    ->numeric(),
            ]);
    }
}
