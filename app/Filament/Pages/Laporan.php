<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Laporan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.laporan';
    
    protected static ?string $navigationGroup = 'Analitik';
    
    protected static ?string $title = 'Laporan Penjualan';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverview::class,
            \App\Filament\Widgets\IncomeChart::class,
            \App\Filament\Widgets\TopProductsChart::class,
        ];
    }
}
