<?php

namespace App\Filament\Resources\Smes\Schemas;

use Dotswan\MapPicker\Fields\Map;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SmeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Usaha')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Usaha/Merek')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('owner_name')
                            ->label('Nama Pemilik')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('nik')
                            ->label('NIK Pemilik')
                            ->required()
                            ->maxLength(16)
                            ->unique(ignoreRecord: true),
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
                            ->label('Status Binaan')
                            ->options([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif',
                                'binaan_baru' => 'Binaan Baru',
                            ])
                            ->required()
                            ->default('binaan_baru'),
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Pemetaan Spasial (GIS)')
                    ->schema([
                        // Widget Peta Interaktif
                        Map::make('location')
                            ->label('Geser Pin ke Lokasi Usaha')
                            ->columnSpanFull()
                            // Menggunakan Named Arguments sesuai spesifikasi v3
                            ->defaultLocation(latitude: -9.4124, longitude: 119.2312)
                            ->afterStateHydrated(function ($state, $record, Set $set): void {
                                $set('location', ['lat' => $record?->latitude, 'lng' => $record?->longitude]);
                            })
                            ->afterStateUpdated(function (Set $set, ?array $state): void {
                                $set('latitude', $state['lat']);
                                $set('longitude', $state['lng']);
                            })
                            ->clickable(true)
                            ->draggable(true)
                            ->showMarker(true)
                            ->dehydrated(false)
                            ->zoom(12),
                        // Hidden field untuk menyimpan data ke database
                        Hidden::make('latitude'),
                        Hidden::make('longitude'),
                    ]),
            ]);
    }
}
