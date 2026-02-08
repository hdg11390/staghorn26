<?php

namespace App\Filament\Resources\Inoculateds;

use App\Filament\Resources\Inoculateds\Pages\CreateInoculated;
use App\Filament\Resources\Inoculateds\Pages\EditInoculated;
use App\Filament\Resources\Inoculateds\Pages\ListInoculateds;
use App\Filament\Resources\Inoculateds\Schemas\InoculatedForm;
use App\Filament\Resources\Inoculateds\Tables\InoculatedsTable;
use App\Models\Inoculated;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InoculatedResource extends Resource
{
    protected static ?string $model = Inoculated::class;

    protected static ?string $modelLabel = 'Vaccination';
    public static function getNavigationGroup(): ?string
    {
        return 'Vaccines';
    }




    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;



    public static function form(Schema $schema): Schema
    {
        return InoculatedForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InoculatedsTable::configure($table);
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
            'index' => ListInoculateds::route('/'),
            'create' => CreateInoculated::route('/create'),
            'edit' => EditInoculated::route('/{record}/edit'),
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
