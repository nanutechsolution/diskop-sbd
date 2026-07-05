<?php

namespace App\Filament\Resources\Cooperatives\Pages;

use App\Filament\Resources\Cooperatives\CooperativeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCooperative extends EditRecord
{
    protected static string $resource = CooperativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
