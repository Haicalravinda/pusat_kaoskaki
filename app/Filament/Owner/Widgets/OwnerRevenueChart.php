<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OwnerRevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Pendapatan 30 Hari Terakhir';

    protected static ?string $description = 'Grafik pendapatan harian dari transaksi yang sudah lunas';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $data = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill in missing dates with 0
        $labels = [];
        $values = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->format('d M');
            $found = $data->firstWhere('date', $date);
            $values[] = $found ? (int) $found->total : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan (Rp)',
                    'data' => $values,
                    'fill' => 'start',
                    'borderColor' => '#F59E0B',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.08)',
                    'tension' => 0.4,
                    'borderWidth' => 3,
                    'pointBackgroundColor' => '#F59E0B',
                    'pointBorderColor' => '#fff',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 6,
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
                        'maxTicksLimit' => 10,
                        'font' => ['family' => 'Outfit, sans-serif', 'size' => 11, 'weight' => '500'],
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
