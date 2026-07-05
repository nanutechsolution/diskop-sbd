<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class HealthDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    protected static string|UnitEnum|null $navigationGroup = 'Audit & Keamanan';
    protected static ?string $navigationLabel = 'Health Monitor';
    protected static ?string $slug = 'health-monitor';
    protected string $view = 'filament.pages.health-dashboard';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->email === 'admin@sumbabaratdaya.go.id';
    }
}
