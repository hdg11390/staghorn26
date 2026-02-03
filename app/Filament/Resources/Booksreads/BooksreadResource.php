<?php

namespace App\Filament\Resources\Booksreads;

use App\Filament\Resources\Booksreads\Pages\CreateBooksread;
use App\Filament\Resources\Booksreads\Pages\EditBooksread;
use App\Filament\Resources\Booksreads\Pages\ListBooksreads;
use App\Filament\Resources\Booksreads\Pages\ViewBooksread;
use App\Filament\Resources\Booksreads\Schemas\BooksreadForm;
use App\Filament\Resources\Booksreads\Schemas\BooksreadInfolist;
use App\Filament\Resources\Booksreads\Tables\BooksreadsTable;
use App\Models\Booksread;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BooksreadResource extends Resource
{
    protected static ?string $model = Booksread::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BooksreadForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BooksreadInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BooksreadsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBooksreads::route('/'),
            'create' => CreateBooksread::route('/create'),
            'view' => ViewBooksread::route('/{record}'),
            'edit' => EditBooksread::route('/{record}/edit'),
        ];
    }
}
