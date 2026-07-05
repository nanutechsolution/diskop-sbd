<?php

namespace App\Filament\Resources\TrainingPrograms\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TrainingProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Program / Pelatihan')
                    ->required()
                    ->maxLength(200)
                    ->columnSpanFull(),
                DatePicker::make('start_date')
                    ->label('Tanggal Mulai')
                    ->required(),
                DatePicker::make('end_date')
                    ->label('Tanggal Selesai')
                    ->required()
                    ->afterOrEqual('start_date'),
                Select::make('status')
                    ->label('Status Program')
                    ->options([
                        'draft' => 'Perencanaan',
                        'berjalan' => 'Sedang Berjalan',
                        'selesai' => 'Selesai',
                    ])
                    ->required()
                    ->default('draft'),
                RichEditor::make('description')
                    ->label('Deskripsi Program & Kriteria')
                    ->columnSpanFull(),
            ]);
    }
}
