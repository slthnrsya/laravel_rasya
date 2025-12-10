<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class ProductSalesTableWidget extends Widget
{
    protected static ?string $heading = '📊 Statistik Penjualan Per Produk';
    
    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.product-sales-table-widget';

    public function getTableData(): array
    {
        $totalRevenue = Sale::sum('total_amount');

        // Ambil data dari database dengan GROUP BY
        $salesData = Sale::query()
            ->select(
                'product_id',
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy('product_id')
            ->orderByRaw('SUM(total_amount) DESC')
            ->with('product')
            ->get()
            ->map(function ($sale) use ($totalRevenue) {
                return [
                    'product_name' => $sale->product->name ?? '-',
                    'product_price' => $sale->product->price ?? 0,
                    'total_transactions' => $sale->total_transactions,
                    'total_quantity' => $sale->total_quantity,
                    'total_revenue' => $sale->total_revenue,
                    'percentage' => ($sale->total_revenue / $totalRevenue) * 100,
                ];
            })
            ->toArray();

        return [
            'data' => $salesData,
        ];
    }
}
