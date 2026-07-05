<?php

namespace App\Filament\Resources\Cooperatives;

use App\Filament\Resources\Cooperatives\Pages\CreateCooperative;
use App\Filament\Resources\Cooperatives\Pages\EditCooperative;
use App\Filament\Resources\Cooperatives\Pages\ListCooperatives;
use App\Filament\Resources\Cooperatives\Schemas\CooperativeForm;
use App\Filament\Resources\Cooperatives\Tables\CooperativesTable;
use App\Models\Cooperative;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CooperativeResource extends Resource
{
    protected static ?string $model = Cooperative::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';
    protected static string|UnitEnum|null $navigationGroup = 'Entitas Bisnis';
    protected static ?string $modelLabel = 'Koperasi';
    protected static ?string $pluralModelLabel = 'Data Koperasi';
    public static function form(Schema $schema): Schema
    {
        return CooperativeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CooperativesTable::configure($table);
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
            'index' => ListCooperatives::route('/'),
            'create' => CreateCooperative::route('/create'),
            'edit' => EditCooperative::route('/{record}/edit'),
        ];
    }
}
