<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\Widget;

class OwnerWelcomeBanner extends Widget
{
    protected static string $view = 'filament.owner.widgets.owner-welcome-banner';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 0;

    public function getData(): array
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_price');
        $todayRevenue = Order::where('payment_status', 'paid')->whereDate('created_at', today())->sum('total_price');
        $monthRevenue = Order::where('payment_status', 'paid')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_price');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalStaff = User::where('role', 'admin')->count();

        return [
            'totalRevenue' => $totalRevenue,
            'todayRevenue' => $todayRevenue,
            'monthRevenue' => $monthRevenue,
            'totalOrders' => $totalOrders,
            'totalProducts' => $totalProducts,
            'totalStaff' => $totalStaff,
        ];
    }
}
