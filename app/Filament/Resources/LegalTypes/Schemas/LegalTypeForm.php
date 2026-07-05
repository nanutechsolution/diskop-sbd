<?php

namespace App\Filament\Resources\LegalTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LegalTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              TextInput::make('name')
                    ->label('Nama Badan Hukum')
                    ->required()
                    ->unique(ignoreRecord: true),
            ]);
    }
}
