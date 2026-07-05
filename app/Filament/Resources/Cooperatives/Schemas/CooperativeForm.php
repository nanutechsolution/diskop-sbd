<?php

namespace App\Filament\Resources\Cooperatives\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CooperativeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Koperasi')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Koperasi')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('legal_number')
                            ->label('Nomor Badan Hukum')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                        TextInput::make('leader_name')
                            ->label('Nama Ketua')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20),
                        Select::make('business_sector_id')
                            ->label('Sektor Usaha')
                            ->relationship('businessSector', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('status')
                            ->label('Status Operasional')
                            ->options([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif',
                                'dibekukan' => 'Dibekukan',
                            ])
                            ->required()
                            ->default('aktif'),
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
