<?php

namespace App\Filament\Resources\MonitoringReports\Tables;

use App\Models\MonitoringReport;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MonitoringReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reportable.name')
                    ->label('Entitas Terperiksa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('reportable_type')
                    ->label('Tipe')
                    ->formatStateUsing(fn(string $state): string => class_basename($state)),
                TextColumn::make('inspection_date')
                    ->label('Tgl Inspeksi')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Petugas')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'primary' => 'draft',
                        'warning' => 'terkirim',
                        'success' => 'diverifikasi',
                        'danger' => 'tindak_lanjut',
                    ]),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'terkirim' => 'Terkirim',
                        'diverifikasi' => 'Diverifikasi',
                        'tindak_lanjut' => 'Tindak Lanjut',
                    ]),
            ])
            ->recordActions([
                Action::make('verifikasi_admin')
                    ->label('Verifikasi Admin')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Dokumen')
                    ->modalDescription('Apakah Anda yakin dokumen ini telah lengkap dan sah untuk diverifikasi?')
                    ->visible(fn(MonitoringReport $record): bool => $record->status === 'terkirim')
                    ->action(function (MonitoringReport $record) {
                        $record->update(['status' => 'diverifikasi']);
                    }),
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
