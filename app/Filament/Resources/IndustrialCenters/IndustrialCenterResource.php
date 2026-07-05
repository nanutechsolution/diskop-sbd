<?php

namespace App\Filament\Resources\IndustrialCenters;

use App\Filament\Resources\IndustrialCenters\Pages\CreateIndustrialCenter;
use App\Filament\Resources\IndustrialCenters\Pages\EditIndustrialCenter;
use App\Filament\Resources\IndustrialCenters\Pages\ListIndustrialCenters;
use App\Filament\Resources\IndustrialCenters\Schemas\IndustrialCenterForm;
use App\Filament\Resources\IndustrialCenters\Tables\IndustrialCentersTable;
use App\Models\IndustrialCenter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IndustrialCenterResource extends Resource
{
    protected static ?string $model = IndustrialCenter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Sentra Industri';

    protected static ?string $modelLabel = 'Sentra Industri';

    protected static ?string $pluralModelLabel = 'Sentra Industri';

    protected static ?int $navigationSort = 8;
    public static function form(Schema $schema): Schema
    {
        return IndustrialCenterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IndustrialCentersTable::configure($table);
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
            'index' => ListIndustrialCenters::route('/'),
            'create' => CreateIndustrialCenter::route('/create'),
            'edit' => EditIndustrialCenter::route('/{record}/edit'),
        ];
    }
}
