<?php

namespace App\Filament\Resources\ProductResource\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStockStats extends BaseWidget
{
    protected function getStats(): array
    {
        $menipis = Product::where('stock', '<=', 10)->count();
        $aman = Product::where('stock', '>', 10)->where('stock', '<=', 20)->count();
        $banyak = Product::where('stock', '>', 20)->count();

        return [
            Stat::make('Stok Menipis', $menipis . ' Produk')
                ->description('Stok <= 10')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
            Stat::make('Stok Aman', $aman . ' Produk')
                ->description('Stok 11 - 20')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),
            Stat::make('Stok Banyak', $banyak . ' Produk')
                ->description('Stok > 20')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
        ];
    }
}
