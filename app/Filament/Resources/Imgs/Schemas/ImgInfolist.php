<?php

namespace App\Filament\Resources\Imgs\Schemas;

use App\Models\Img;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ImgInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID')
                    ->numeric(),
                TextEntry::make('callName'),
                TextEntry::make('img_pos'),
                TextEntry::make('pics'),
                TextEntry::make('img_by'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Img $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
