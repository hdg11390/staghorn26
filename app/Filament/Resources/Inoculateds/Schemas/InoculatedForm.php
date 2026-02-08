<?php

namespace App\Filament\Resources\Inoculateds\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InoculatedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('callName')
                    ->label('Call Name')
                    ->required(),
                Select::make('vaccine_id')
                    ->relationship('vaccine', 'name')
                    ->required(),
                DatePicker::make('dateGiven')
                    ->label('Date Given')
                    ->required(),
                Select::make('duration')
                    ->options([
                        '1' => 'Four Weeks',
                        '2' => 'One Year',
                        '3' => 'Three Years',
                    ])
                    ->required(),
                Hidden::make('dateDue')
                    ->label('Due Date'),
            ]);
    }
}
