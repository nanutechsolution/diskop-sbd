<?php

namespace App\Filament\Resources\LegalTypes\Pages;

use App\Filament\Resources\LegalTypes\LegalTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLegalType extends EditRecord
{
    protected static string $resource = LegalTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
