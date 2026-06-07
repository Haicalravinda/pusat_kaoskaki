<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class OwnerStatsWidget extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // This month vs last month revenue
        $thisMonthRevenue = (int) Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        $lastMonthRevenue = (int) Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total_price');
        $revenueGrowth = $lastMonthRevenue > 0
            ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : ($thisMonthRevenue > 0 ? 100 : 0);

        // Orders today vs yesterday
        $todayOrders = Order::whereDate('created_at', today())->count();
        $yesterdayOrders = Order::whereDate('created_at', today()->subDay())->count();
        $orderDiff = $todayOrders - $yesterdayOrders;

        // Products sold
        $thisMonthSold = (int) OrderItem::whereHas('order', fn ($q) => $q
            ->where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
        )->sum('quantity');
        $lastMonthSold = (int) OrderItem::whereHas('order', fn ($q) => $q
            ->where('payment_status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
        )->sum('quantity');

        // Pending + processing orders
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();

        // Weekly chart (7 days)
        $weeklyData = collect(range(6, 0))->map(fn ($i) => 
            (int) Order::where('payment_status', 'paid')
                ->whereDate('created_at', today()->subDays($i))
                ->sum('total_price')
        )->toArray();

        return [
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($thisMonthRevenue, 0, ',', '.'))
                ->description($revenueGrowth >= 0 ? "+{$revenueGrowth}% dari bulan lalu" : "{$revenueGrowth}% dari bulan lalu")
                ->descriptionIcon($revenueGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down', IconPosition::Before)
                ->chart($weeklyData)
                ->color($revenueGrowth >= 0 ? 'success' : 'danger'),

            Stat::make('Pesanan Hari Ini', $todayOrders . ' pesanan')
                ->description($orderDiff >= 0 ? "+{$orderDiff} dari kemarin" : "{$orderDiff} dari kemarin")
                ->descriptionIcon($orderDiff >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down', IconPosition::Before)
                ->chart([3, 5, 2, 7, 4, 6, max($todayOrders, 1)])
                ->color('info'),

            Stat::make('Produk Terjual Bulan Ini', $thisMonthSold . ' Lusin')
                ->description('Bulan lalu: ' . $lastMonthSold . ' Lusin')
                ->descriptionIcon('heroicon-m-cube', IconPosition::Before)
                ->chart([4, 6, 2, 8, 3, 7, max($thisMonthSold, 1)])
                ->color('warning'),

            Stat::make('Butuh Perhatian', ($pendingOrders + $processingOrders) . ' pesanan')
                ->description($pendingOrders . ' pending, ' . $processingOrders . ' diproses')
                ->descriptionIcon('heroicon-m-exclamation-triangle', IconPosition::Before)
                ->color(($pendingOrders + $processingOrders) > 5 ? 'danger' : 'warning'),
        ];
    }
}
