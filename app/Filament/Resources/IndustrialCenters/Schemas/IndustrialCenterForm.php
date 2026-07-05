<?php

namespace App\Filament\Resources\IndustrialCenters\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IndustrialCenterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('village_id')
                    ->relationship('village', 'name')
                    ->label('Desa/Kelurahan')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('name')->required()->label('Nama Sentra IKM'),
                TextInput::make('specialization')->label('Produk Unggulan'),
            ]);
    }
}
