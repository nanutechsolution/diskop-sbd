<?php

namespace App\Filament\Resources\LegalTypes;

use App\Filament\Resources\LegalTypes\Pages\CreateLegalType;
use App\Filament\Resources\LegalTypes\Pages\EditLegalType;
use App\Filament\Resources\LegalTypes\Pages\ListLegalTypes;
use App\Filament\Resources\LegalTypes\Schemas\LegalTypeForm;
use App\Filament\Resources\LegalTypes\Tables\LegalTypesTable;
use App\Models\LegalType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LegalTypeResource extends Resource
{
    protected static ?string $model = LegalType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Jenis Legalitas';

    protected static ?string $modelLabel = 'Jenis Legalitas';

    protected static ?string $pluralModelLabel = 'Jenis Legalitas';

    protected static ?int $navigationSort = 9;
    public static function form(Schema $schema): Schema
    {
        return LegalTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegalTypesTable::configure($table);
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
            'index' => ListLegalTypes::route('/'),
            'create' => CreateLegalType::route('/create'),
            'edit' => EditLegalType::route('/{record}/edit'),
        ];
    }
}
