<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Cabang;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class OwnerCabangRevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Penjualan Per Cabang';

    protected static ?string $description = 'Akumulasi total pendapatan dari setiap cabang';

    protected static ?int $sort = 4;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $data = Cabang::select('cabangs.number as name')
            ->selectSub(
                \App\Models\Order::selectRaw('COALESCE(SUM(total_price), 0)')
                    ->whereColumn('orders.cabang_id', 'cabangs.id')
                    ->where('payment_status', 'paid'),
                'total_revenue'
            )
            ->get();

        $labels = [];
        $values = [];

        foreach ($data as $row) {
            $labels[] = $row->name;
            $values[] = (int) $row->total_revenue;
        }

        // If no data, provide a placeholder
        if (empty($values)) {
            $labels = ['Pusat', 'Cabang A'];
            $values = [0, 0];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Pendapatan (Rp)',
                    'data' => $values,
                    'backgroundColor' => [
                        '#F59E0B',
                        '#3B82F6',
                        '#10B981',
                        '#8B5CF6',
                        '#EF4444'
                    ],
                    'borderRadius' => 8,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => false],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(context) { return 'Rp ' + context.raw.toLocaleString('id-ID'); }",
                    ],
                ],
            ],
            'scales' => [
                'y' => [
                    'grid' => ['color' => 'rgba(226, 232, 240, 0.4)', 'drawBorder' => false],
                    'ticks' => [
                        'color' => '#94a3b8',
                        'font' => ['family' => 'Outfit, sans-serif', 'size' => 11, 'weight' => '500'],
                    ],
                ],
                'x' => [
                    'grid' => ['display' => false],
                    'ticks' => [
                        'color' => '#94a3b8',
                        'font' => ['family' => 'Outfit, sans-serif', 'size' => 11, 'weight' => '500'],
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
