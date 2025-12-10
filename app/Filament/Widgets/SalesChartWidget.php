<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SalesChartWidget extends ChartWidget
{
    protected ?string $heading = '📈 Grafik Penjualan Per Produk';

    protected static ?string $maxContentWidth = '100%';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $sales = Sale::with('product')
            ->select('product_id', DB::raw('SUM(total_amount) as total_revenue'), DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('product_id')
            ->orderByRaw('SUM(total_amount) DESC')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Penjualan (Rp)',
                    'data' => $sales->pluck('total_revenue')->toArray(),
                    'backgroundColor' => [
                        '#3B82F6',
                        '#8B5CF6',
                        '#EC4899',
                        '#F59E0B',
                        '#10B981',
                        '#06B6D4',
                    ],
                    'borderColor' => '#fff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $sales->map(fn ($sale) => $sale->product->name)->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
