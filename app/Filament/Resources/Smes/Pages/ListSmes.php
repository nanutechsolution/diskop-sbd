<?php

namespace App\Filament\Resources\Smes\Pages;

use App\Filament\Exports\SmeExporter;
use App\Filament\Resources\Smes\SmeResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ExportAction;
use Filament\Resources\Pages\ListRecords;

class ListSmes extends ListRecords
{
    protected static string $resource = SmeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(SmeExporter::class)
                ->label('Unduh Laporan Excel')
                ->color('success')
                ->icon('heroicon-o-document-arrow-down'),
            CreateAction::make(),
        ];
    }
}
