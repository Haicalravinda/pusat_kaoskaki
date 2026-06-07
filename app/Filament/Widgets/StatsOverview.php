<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        $orderQuery = Order::query();
        $revenueQuery = Order::where('payment_status', 'paid');

        if ($startDate) {
            $orderQuery->whereDate('created_at', '>=', \Carbon\Carbon::parse($startDate));
            $revenueQuery->whereDate('created_at', '>=', \Carbon\Carbon::parse($startDate));
        }
        if ($endDate) {
            $orderQuery->whereDate('created_at', '<=', \Carbon\Carbon::parse($endDate));
            $revenueQuery->whereDate('created_at', '<=', \Carbon\Carbon::parse($endDate));
        }

        $totalOrders = $orderQuery->count();
        
        // Dynamic today calculation
        $todayOrders = Order::whereDate('created_at', today())->count();
        
        $totalProducts = Product::where('is_available', true)->count();

        return [
            Stat::make('Total Pesanan', number_format($totalOrders))
                ->description($todayOrders . ' pesanan hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag', IconPosition::Before)
                ->chart([7, 3, 10, 5, 15, 8, 17])
                ->color('primary'),
            Stat::make('Produk Aktif', $totalProducts)
                ->description('Tersedia di katalog')
                ->descriptionIcon('heroicon-m-cube', IconPosition::Before)
                ->chart([5, 8, 12, 10, 15, 14, 18])
                ->color('info'),
        ];
    }
}
