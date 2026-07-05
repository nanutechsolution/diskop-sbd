<?php

namespace App\Filament\Resources\Smes;

use App\Filament\Resources\Smes\Pages\CreateSme;
use App\Filament\Resources\Smes\Pages\EditSme;
use App\Filament\Resources\Smes\Pages\ListSmes;
use App\Filament\Resources\Smes\Schemas\SmeForm;
use App\Filament\Resources\Smes\Tables\SmesTable;
use App\Models\Sme;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SmeResource extends Resource
{
    protected static ?string $model = Sme::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';
    protected static string|UnitEnum|null $navigationGroup = 'Entitas Bisnis';
    protected static ?string $modelLabel = 'UKM / IKM';
    protected static ?string $pluralModelLabel = 'Data UKM / IKM';
    public static function form(Schema $schema): Schema
    {
        return SmeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SmesTable::configure($table);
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
            'index' => ListSmes::route('/'),
            'create' => CreateSme::route('/create'),
            'edit' => EditSme::route('/{record}/edit'),
        ];
    }
}
