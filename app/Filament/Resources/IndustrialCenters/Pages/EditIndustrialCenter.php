<?php

namespace App\Filament\Resources\IndustrialCenters\Pages;

use App\Filament\Resources\IndustrialCenters\IndustrialCenterResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIndustrialCenter extends EditRecord
{
    protected static string $resource = IndustrialCenterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
