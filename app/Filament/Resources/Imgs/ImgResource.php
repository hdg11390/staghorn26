<?php

namespace App\Filament\Resources\Imgs;

use App\Filament\Resources\Imgs\Pages\CreateImg;
use App\Filament\Resources\Imgs\Pages\EditImg;
use App\Filament\Resources\Imgs\Pages\ListImgs;
use App\Filament\Resources\Imgs\Pages\ViewImg;
use App\Filament\Resources\Imgs\Schemas\ImgForm;
use App\Filament\Resources\Imgs\Schemas\ImgInfolist;
use App\Filament\Resources\Imgs\Tables\ImgsTable;
use App\Models\Img;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ImgResource extends Resource
{
    protected static ?string $model = Img::class;

    protected static ?string $modelLabel = 'Image';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ImgForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ImgInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ImgsTable::configure($table);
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
            'index' => ListImgs::route('/'),
            'create' => CreateImg::route('/create'),
            'view' => ViewImg::route('/{record}'),
            'edit' => EditImg::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
