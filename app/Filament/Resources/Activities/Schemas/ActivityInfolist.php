<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Transaksi Log')
                    ->schema([
                        TextEntry::make('causer.name')
                            ->label('Petugas Eksekutor')
                            ->default('Sistem / Publik'),

                        TextEntry::make('description')
                            ->label('Deskripsi Aksi'),

                        TextEntry::make('subject_type')
                            ->label('Entitas Terdampak')
                            ->formatStateUsing(fn($state) => class_basename($state)),

                        TextEntry::make('created_at')
                            ->label('Waktu Kejadian')
                            ->dateTime('d M Y, H:i:s'),
                    ])->columns(2),

                Section::make('Perbandingan Data (Payload Audit)')
                    ->schema([
                        KeyValueEntry::make('properties.old')
                            ->label('Data Lama (Sebelum Perubahan)'),

                        KeyValueEntry::make('properties.attributes')
                            ->label('Data Baru (Setelah Perubahan)'),
                    ])->columns(2)
                    ->visible(fn($record) => $record && $record->properties->has('attributes')),
            ]);
    }
}
