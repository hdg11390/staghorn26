<?php

namespace App\Filament\Resources\Booksreads\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BooksreadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                TextInput::make('author'),
                DatePicker::make('publish'),
                TextInput::make('pages')
                    ->numeric(),
                TextInput::make('publisher'),
                TextInput::make('media'),
                DatePicker::make('start_date'),
                DatePicker::make('finish_date'),
                TextInput::make('series'),
                TextInput::make('goodreads'),
            ]);
    }
}
