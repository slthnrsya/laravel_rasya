<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SalesBarChartWidget extends ChartWidget
{
    protected ?string $heading = '📊 Diagram Batang Penjualan';

    protected static ?string $maxContentWidth = '100%';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $sales = Sale::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(total_amount) as total_revenue'))
            ->groupBy('product_id')
            ->orderByRaw('SUM(total_amount) DESC')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Quantity (Unit)',
                    'data' => $sales->pluck('total_quantity')->toArray(),
                    'backgroundColor' => '#3B82F6',
                    'borderColor' => '#1E40AF',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Total Revenue (Juta Rp)',
                    'data' => $sales->map(fn ($s) => $s->total_revenue / 1000000)->toArray(),
                    'backgroundColor' => '#8B5CF6',
                    'borderColor' => '#6D28D9',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $sales->map(fn ($sale) => $sale->product->name)->toArray(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'x',
            'responsive' => true,
            'maintainAspectRatio' => true,
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'padding' => 15,
                        'font' => ['size' => 12],
                    ],
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'padding' => 10,
                    ],
                ],
                'x' => [
                    'ticks' => [
                        'padding' => 10,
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
