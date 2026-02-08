<?php

namespace App\Filament\Resources\Depos;

use App\Filament\Resources\Depos\Pages\CreateDepos;
use App\Filament\Resources\Depos\Pages\EditDepos;
use App\Filament\Resources\Depos\Pages\ListDepos;
use App\Filament\Resources\Depos\Pages\ViewDepos;
use App\Filament\Resources\Depos\Schemas\DeposForm;
use App\Filament\Resources\Depos\Schemas\DeposInfolist;
use App\Filament\Resources\Depos\Tables\DeposTable;
use App\Models\Depos;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DeposResource extends Resource
{
    protected static ?string $model = Depos::class;

    protected static ?string $modelLabel = 'Deposit';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DeposForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DeposInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DeposTable::configure($table);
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
            'index' => ListDepos::route('/'),
            'create' => CreateDepos::route('/create'),
            'view' => ViewDepos::route('/{record}'),
            'edit' => EditDepos::route('/{record}/edit'),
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
