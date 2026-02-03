<?php

namespace App\Filament\Resources\Imgs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ImgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('callName')
                    ->label('Call Name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('img_pos')
                    ->label('Image Position')
                    ->numeric()
                    ->required(),
                TextInput::make('pics')
                    ->label('Image Location')
                    ->required()
                    ->maxLength(255),
                TextInput::make('img_by')
                    ->label('Image By:')
                    ->default('H.de Groot'),
            ]);
    }
}
