<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Transaksi Log')
                    ->schema([
                        TextInput::make('causer.name')
                            ->label('Petugas Eksekutor')
                            ->default('Sistem / Public')
                            ->disabled(),
                        TextInput::make('description')
                            ->label('Deskripsi Aksi')
                            ->disabled(),
                        TextInput::make('subject_type')
                            ->label('Entitas Terdampak')
                            ->formatStateUsing(fn($state) => class_basename($state))
                            ->disabled(),
                        DateTimePicker::make('created_at')
                            ->label('Waktu Kejadian')
                            ->disabled(),
                    ])->columns(2),

                Section::make('Perbandingan Data (Payload)')
                    ->schema([
                        KeyValue::make('properties.old')
                            ->label('Data Lama (Sebelum Perubahan)')
                            ->disabled(),
                        KeyValue::make('properties.attributes')
                            ->label('Data Baru (Setelah Perubahan)')
                            ->disabled(),
                    ])->columns(2)
                    ->visible(fn($record) => $record && $record->properties->has('attributes')),
            ]);
    }
}
