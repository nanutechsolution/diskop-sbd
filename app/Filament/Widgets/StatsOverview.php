<?php

namespace App\Filament\Widgets;

use App\Models\Cooperative;
use App\Models\MonitoringReport;
use App\Models\Sme;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    /**
     * Mengatur urutan widget agar tampil paling atas di Dashboard
     */
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Koperasi', Cooperative::count())
                ->description('Seluruh Koperasi Terdaftar')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Sparkline rekaan visual
                
            Stat::make('Total UKM / IKM', Sme::count())
                ->description('Pelaku Usaha Mikro & Kecil')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning')
                ->chart([3, 12, 5, 20, 8, 22, 30]),
                
            Stat::make('Laporan Diverifikasi', MonitoringReport::where('status', 'diverifikasi')->count())
                ->description('Laporan Monitoring Sah')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('primary')
                ->chart([1, 4, 2, 8, 5, 10, 15]),
        ];
    }
}