<?php

namespace App\Filament\Resources\MonitoringReports\Pages;

use App\Filament\Resources\MonitoringReports\MonitoringReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMonitoringReports extends ListRecords
{
    protected static string $resource = MonitoringReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
