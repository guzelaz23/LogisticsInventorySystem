<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\BusinessMetricsWidget;
use App\Filament\Widgets\InventoryHealthWidget;
use App\Filament\Widgets\InventoryValueByCategoryChart;
use App\Filament\Widgets\LowStockAlertWidget;
use App\Filament\Widgets\MonthlyStockMovementChart;
use App\Filament\Widgets\RecentActivityWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\TopBranchConsumptionChart;
use App\Filament\Widgets\TopConsumedItemsChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon  = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?int $navigationSort     = -2;

    public function getSubheading(): ?string
    {
        $name = auth()->user()?->name ?? 'Admin';
        return "Welcome back, {$name} 👋";
    }

    public function getWidgets(): array
    {
        return [
            InventoryHealthWidget::class,
            StatsOverviewWidget::class,
            InventoryValueByCategoryChart::class,
            MonthlyStockMovementChart::class,
            RecentActivityWidget::class,
            BusinessMetricsWidget::class,
            TopBranchConsumptionChart::class,
            LowStockAlertWidget::class,
            TopConsumedItemsChart::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return 3;
    }
}
