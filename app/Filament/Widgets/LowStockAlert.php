<?php

namespace App\Filament\Widgets;

use App\Models\Inventory;
use Filament\Widgets\Widget;

class LowStockAlert extends Widget
{
    protected static string $view = 'filament.widgets.low-stock-alert';
    
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 2;

    public function getLowStockItems()
    {
        return Inventory::whereRaw('quantity <= low_stock_threshold')->get();
    }
}
