<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SalesStatisticsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalRevenue = Sale::sum('total_amount');
        $totalSales = Sale::count();
        $totalQuantity = Sale::sum('quantity');
        $averageOrderValue = Sale::avg('total_amount');

        return [
            Stat::make('Total Penjualan', number_format($totalSales))
                ->description('Jumlah transaksi')
                ->color('success'),
            
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue / 1000000, 1) . 'M')
                ->description('Total revenue')
                ->color('info'),
            
            Stat::make('Total Unit Terjual', number_format($totalQuantity))
                ->description('Unit yang terjual')
                ->color('warning'),
            
            Stat::make('Rata-rata Order', 'Rp ' . number_format($averageOrderValue / 1000000, 1) . 'M')
                ->description('Rata-rata per transaksi')
                ->color('danger'),
        ];
    }
}

