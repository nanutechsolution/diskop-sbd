<?php

namespace App\Filament\Resources\LegalTypes\Pages;

use App\Filament\Resources\LegalTypes\LegalTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLegalTypes extends ListRecords
{
    protected static string $resource = LegalTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
