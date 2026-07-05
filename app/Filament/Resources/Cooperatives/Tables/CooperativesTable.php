<?php

namespace App\Filament\Resources\Cooperatives\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CooperativesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Koperasi')
                    ->searchable(),
                TextColumn::make('legal_number')
                    ->label('No. Badan Hukum')
                    ->searchable(),
                TextColumn::make('leader_name')
                    ->label('Ketua'),
                TextColumn::make('businessSector.name')
                    ->label('Sektor')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'aktif',
                        'danger' => 'dibekukan',
                        'warning' => 'tidak_aktif',
                    ]),
            ])
            ->filters([
                SelectFilter::make('business_sector_id')
                    ->relationship('businessSector', 'name')
                    ->label('Filter Sektor'),
                SelectFilter::make('status')
                    ->options([
                        'aktif' => 'Aktif',
                        'tidak_aktif' => 'Tidak Aktif',
                        'dibekukan' => 'Dibekukan',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
