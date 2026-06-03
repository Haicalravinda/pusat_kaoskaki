<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopProductsChart extends ChartWidget
{
    protected static ?string $heading = 'Produk Terlaris';
    
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        $query = OrderItem::select('product_id', DB::raw('SUM(quantity) as total'))
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total', 'desc')
            ->limit(5);

        if ($startDate || $endDate) {
            $query->whereHas('order', function ($q) use ($startDate, $endDate) {
                if ($startDate) {
                    $q->whereDate('created_at', '>=', \Carbon\Carbon::parse($startDate));
                }
                if ($endDate) {
                    $q->whereDate('created_at', '<=', \Carbon\Carbon::parse($endDate));
                }
            });
        }

        $data = $query->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Terjual',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#1976D2', // Royal Blue
                        '#00C9FF', // Electric Cyan
                        '#3f51b5', // Indigo Accent
                        '#ff4081', // Coral Red Accent
                        '#10B981', // Emerald Accent
                    ],
                    'borderRadius' => 6,
                    'barThickness' => 20,
                ],
            ],
            'labels' => $data->map(fn ($item) => $item->product->name ?? 'N/A')->toArray(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'grid' => [
                        'color' => 'rgba(226, 232, 240, 0.5)',
                        'drawBorder' => false,
                    ],
                    'ticks' => [
                        'color' => '#64748b',
                        'precision' => 0,
                        'font' => [
                            'family' => 'Plus Jakarta Sans, sans-serif',
                            'size' => 11,
                            'weight' => '500',
                        ],
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'color' => '#64748b',
                        'font' => [
                            'family' => 'Plus Jakarta Sans, sans-serif',
                            'size' => 11,
                            'weight' => '500',
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
