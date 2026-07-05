<?php

namespace App\Filament\Resources\IndustrialCenters\Pages;

use App\Filament\Resources\IndustrialCenters\IndustrialCenterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIndustrialCenters extends ListRecords
{
    protected static string $resource = IndustrialCenterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
