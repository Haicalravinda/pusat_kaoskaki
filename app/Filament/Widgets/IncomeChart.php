<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class IncomeChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Pendapatan 7 Hari Terakhir';
    
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        $query = Order::where('payment_status', 'paid')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->groupBy('date')
            ->orderBy('date', 'desc');

        if ($startDate) {
            $query->whereDate('created_at', '>=', \Carbon\Carbon::parse($startDate));
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', \Carbon\Carbon::parse($endDate));
        }

        // Limit only if no filter dates are provided to keep graph tidy
        if (!$startDate && !$endDate) {
            $query->limit(7);
        }

        $data = $query->get()->reverse();

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan (Rp)',
                    'data' => $data->pluck('total')->toArray(),
                    'fill' => 'start',
                    'borderColor' => '#00C9FF', // Electric Cyan
                    'backgroundColor' => 'rgba(0, 201, 255, 0.08)',
                    'tension' => 0.4,
                    'borderWidth' => 3,
                    'pointBackgroundColor' => '#00C9FF',
                    'pointHoverRadius' => 6,
                ],
            ],
            'labels' => $data->pluck('date')->map(fn ($d) => \Carbon\Carbon::parse($d)->format('d M'))->toArray(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false, // Hide label legend since title is clear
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
        return 'line';
    }
}
