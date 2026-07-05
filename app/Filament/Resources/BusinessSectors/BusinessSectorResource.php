<?php

namespace App\Filament\Resources\BusinessSectors;

use App\Filament\Resources\BusinessSectors\Pages\CreateBusinessSector;
use App\Filament\Resources\BusinessSectors\Pages\EditBusinessSector;
use App\Filament\Resources\BusinessSectors\Pages\ListBusinessSectors;
use App\Filament\Resources\BusinessSectors\Schemas\BusinessSectorForm;
use App\Filament\Resources\BusinessSectors\Tables\BusinessSectorsTable;
use App\Models\BusinessSector;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BusinessSectorResource extends Resource
{
    protected static ?string $model = BusinessSector::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static ?string $modelLabel = 'Sektor Usaha';
    protected static ?string $pluralModelLabel = 'Sektor Usaha';
    public static function form(Schema $schema): Schema
    {
        return BusinessSectorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BusinessSectorsTable::configure($table);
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
            'index' => ListBusinessSectors::route('/'),
            'create' => CreateBusinessSector::route('/create'),
            'edit' => EditBusinessSector::route('/{record}/edit'),
        ];
    }
}
