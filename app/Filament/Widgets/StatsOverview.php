<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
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
        
        $totalRevenue = $revenueQuery->sum('total_price');
        $totalProducts = Product::where('is_available', true)->count();

        return [
            Stat::make('Total Pesanan', number_format($totalOrders))
                ->description($todayOrders . ' pesanan hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag', IconPosition::Before)
                ->chart([7, 3, 10, 5, 15, 8, 17])
                ->color('primary'),
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Dari pesanan yang lunas terbayar')
                ->descriptionIcon('heroicon-m-banknotes', IconPosition::Before)
                ->chart([15, 4, 10, 2, 12, 4, 20])
                ->color('success'),
            Stat::make('Produk Aktif', $totalProducts)
                ->description('Tersedia di katalog')
                ->descriptionIcon('heroicon-m-cube', IconPosition::Before)
                ->chart([5, 8, 12, 10, 15, 14, 18])
                ->color('info'),
        ];
    }
}
