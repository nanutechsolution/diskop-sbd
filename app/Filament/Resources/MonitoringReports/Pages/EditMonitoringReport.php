<?php

namespace App\Filament\Resources\MonitoringReports\Pages;

use App\Filament\Resources\MonitoringReports\MonitoringReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonitoringReport extends EditRecord
{
    protected static string $resource = MonitoringReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
