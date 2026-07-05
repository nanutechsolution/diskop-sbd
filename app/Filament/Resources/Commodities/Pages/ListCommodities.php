<?php

namespace App\Filament\Resources\Commodities\Pages;

use App\Filament\Resources\Commodities\CommodityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommodities extends ListRecords
{
    protected static string $resource = CommodityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
