<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OwnerOrderStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Status Pesanan';

    protected static ?string $description = 'Proporsi status pesanan saat ini';

    protected static ?int $sort = 3;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $statuses = [
            'pending' => ['label' => 'Menunggu', 'color' => '#FBBF24'],
            'processing' => ['label' => 'Diproses', 'color' => '#38BDF8'],
            'shipped' => ['label' => 'Dikirim', 'color' => '#818CF8'],
            'completed' => ['label' => 'Selesai', 'color' => '#34D399'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => '#FB7185'],
        ];

        $data = [];
        $labels = [];
        $colors = [];

        foreach ($statuses as $key => $info) {
            $count = Order::where('status', $key)->count();
            if ($count > 0) {
                $data[] = $count;
                $labels[] = $info['label'] . " ({$count})";
                $colors[] = $info['color'];
            }
        }

        // If no data at all, show placeholder
        if (empty($data)) {
            $data = [1];
            $labels = ['Belum ada pesanan'];
            $colors = ['#94a3b8'];
        }

        return [
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderWidth' => 0,
                    'hoverOffset' => 8,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'padding' => 16,
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'font' => [
                            'family' => 'Outfit, sans-serif',
                            'size' => 12,
                            'weight' => '600',
                        ],
                    ],
                ],
            ],
            'cutout' => '65%',
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
