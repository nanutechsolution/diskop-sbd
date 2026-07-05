<?php

namespace App\Filament\Resources\MonitoringReports;

use App\Filament\Resources\MonitoringReports\Pages\CreateMonitoringReport;
use App\Filament\Resources\MonitoringReports\Pages\EditMonitoringReport;
use App\Filament\Resources\MonitoringReports\Pages\ListMonitoringReports;
use App\Filament\Resources\MonitoringReports\Schemas\MonitoringReportForm;
use App\Filament\Resources\MonitoringReports\Tables\MonitoringReportsTable;
use App\Models\MonitoringReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MonitoringReportResource extends Resource
{
    protected static ?string $model = MonitoringReport::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-magnifying-glass';
    protected static string|UnitEnum|null $navigationGroup = 'Sistem Pelaporan';
    protected static ?string $modelLabel = 'Laporan Monitoring';
    protected static ?string $pluralModelLabel = 'Laporan Monitoring';
    public static function form(Schema $schema): Schema
    {
        return MonitoringReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MonitoringReportsTable::configure($table);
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
            'index' => ListMonitoringReports::route('/'),
            'create' => CreateMonitoringReport::route('/create'),
            'edit' => EditMonitoringReport::route('/{record}/edit'),
        ];
    }
}
