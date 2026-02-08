<?php

namespace App\Filament\Resources\Vaccines\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VaccineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name'),
                TextInput::make('slug'),
            ]);
    }
}
