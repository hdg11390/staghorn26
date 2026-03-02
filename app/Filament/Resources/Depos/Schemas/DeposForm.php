<?php

namespace App\Filament\Resources\Depos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeposForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                DatePicker::make('date')
                    ->required(),

                TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->prefix('$')
                    ->rules(['numeric']),

                Select::make('colours')
                    ->label('Colours')
                    ->multiple()
                    ->options([
                        'B' => 'Black',
                        'Y' => 'Yellow',
                        'C' => 'Chocolate',
                    ])
                    ->nullable(),

                Radio::make('sex')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'either' => 'Either',
                    ])
                    ->inline()
                    ->nullable(),

                Select::make('status')
                    ->required()
                    ->options([
                        'active' => 'Active',
                        'complete' => 'Complete',
                        'returned' => 'Returned',
                    ]),

                Textarea::make('comments')
                    ->rows(4),
            ]);
    }
}
