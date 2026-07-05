<?php

namespace App\Filament\Resources\BusinessSectors\Pages;

use App\Filament\Resources\BusinessSectors\BusinessSectorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusinessSectors extends ListRecords
{
    protected static string $resource = BusinessSectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
