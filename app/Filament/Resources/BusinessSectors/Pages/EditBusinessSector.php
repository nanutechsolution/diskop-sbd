<?php

namespace App\Filament\Resources\BusinessSectors\Pages;

use App\Filament\Resources\BusinessSectors\BusinessSectorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBusinessSector extends EditRecord
{
    protected static string $resource = BusinessSectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
