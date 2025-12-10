<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Filament\Widgets\SalesStatisticsWidget;
use App\Filament\Widgets\SalesChartWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\Widget;

class Dashboard extends BaseDashboard
{
    protected static ?int $navigationSort = -2;

    public function getColumns(): array | int
    {
        return 1;
    }

    public function getHeaderWidgets(): array
    {
        return [
            // Stats will appear at the top
        ];
    }

    public function getFooterWidgets(): array
    {
        return [
            // Additional widgets can go here
        ];
    }

    public function getWidgets(): array
    {
        return [
            SalesStatisticsWidget::class,
            SalesChartWidget::class,
        ];
    }
}
