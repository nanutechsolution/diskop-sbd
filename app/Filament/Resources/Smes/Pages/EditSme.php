<?php

namespace App\Filament\Resources\Smes\Pages;

use App\Filament\Resources\Smes\SmeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSme extends EditRecord
{
    protected static string $resource = SmeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
