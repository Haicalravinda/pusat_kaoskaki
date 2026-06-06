<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class BestSellingProductsWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Produk Terlaris (Berdasarkan Penjualan Lunas)';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->select('products.*')
                    ->selectSub(
                        \App\Models\OrderItem::selectRaw('COALESCE(SUM(quantity), 0)')
                            ->join('orders', 'orders.id', '=', 'order_items.order_id')
                            ->where('orders.payment_status', 'paid')
                            ->whereColumn('order_items.product_id', 'products.id'),
                        'total_sold'
                    )
                    ->selectSub(
                        \App\Models\OrderItem::selectRaw('COALESCE(SUM(order_items.price * quantity), 0)')
                            ->join('orders', 'orders.id', '=', 'order_items.order_id')
                            ->where('orders.payment_status', 'paid')
                            ->whereColumn('order_items.product_id', 'products.id'),
                        'total_revenue'
                    )
                    ->orderByDesc('total_sold')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Product $record): string => $record->category?->name ?? '-'),
                Tables\Columns\TextColumn::make('total_sold')
                    ->label('Terjual')
                    ->formatStateUsing(fn ($state) => ($state ?? 0) . ' Lusin')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => ($state ?? 0) > 0 ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Omset Produk')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Sisa Stok')
                    ->formatStateUsing(fn ($state, Product $record) => "{$state} {$record->stock_unit}")
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state <= 10 => 'danger',
                        $state <= 20 => 'warning',
                        default => 'success',
                    }),
            ])
            ->paginated([5]);
    }
}
