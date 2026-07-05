<?php

namespace App\Filament\Widgets;

use App\Models\BusinessSector;
use Filament\Widgets\ChartWidget;

class BusinessSectorChart extends ChartWidget
{
    protected  ?string $heading = 'Distribusi UKM per Sektor Usaha';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Menggunakan withCount untuk optimasi query (Best Practice)
        $sectors = BusinessSector::withCount('smes')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total UKM',
                    'data' => $sectors->pluck('smes_count')->toArray(),
                    'backgroundColor' => [
                        '#3b82f6', // Biru
                        '#10b981', // Hijau
                        '#f59e0b', // Amber/Kuning
                        '#ef4444', // Merah
                        '#8b5cf6', // Ungu
                    ],
                ],
            ],
            'labels' => $sectors->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        // Menggunakan chart model Doughnut untuk tampilan modern
        return 'doughnut';
    }
}
