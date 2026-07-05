<?php

namespace App\Filament\Widgets;

use App\Models\MonitoringReport;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMonitoringReports extends TableWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 3;
    protected static ?string $heading = 'Laporan Monitoring Terbaru Masuk';
    public function table(Table $table): Table
    {
        return $table
            ->query(
                MonitoringReport::query()
                    ->latest()
                    ->limit(5) // Hanya tampilkan 5 laporan terbaru untuk efisiensi
            )
            ->columns([
                TextColumn::make('reportable.name')
                    ->label('Entitas Terperiksa')
                    ->searchable(),
                TextColumn::make('reportable_type')
                    ->label('Tipe')
                    ->formatStateUsing(fn(string $state): string => class_basename($state)),
                TextColumn::make('user.name')
                    ->label('Petugas'),
                TextColumn::make('inspection_date')
                    ->label('Tanggal Inspeksi')
                    ->date('d M Y'),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'primary' => 'draft',
                        'warning' => 'terkirim',
                        'success' => 'diverifikasi',
                        'danger' => 'tindak_lanjut',
                    ]),
            ])
            ->paginated(false) // Matikan pagination di dashboard widget
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
