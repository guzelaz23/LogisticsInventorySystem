<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\StockOut;
use Filament\Widgets\Widget;

class BusinessMetricsWidget extends Widget
{
    protected static string $view              = 'filament.widgets.business-metrics';
    protected static ?int $sort                = 6;
    protected int | string | array $columnSpan = 1;
    protected static bool $isLazy             = false;

    protected function getViewData(): array
    {
        $ago = now()->subMonths(12);

        $totalOut12m     = (int) StockOut::where('date', '>=', $ago)->sum('quantity');
        $avgStock        = (float) (Item::avg('current_stock') ?: 1);
        $turnover        = round($totalOut12m / $avgStock, 1);

        $outByItem       = StockOut::where('date', '>=', $ago)
                              ->selectRaw('item_id, SUM(quantity) as total')
                              ->groupBy('item_id')
                              ->pluck('total')
                              ->sortDesc()
                              ->values();

        $cutoff          = $outByItem->isNotEmpty()
                              ? $outByItem->take((int) ceil($outByItem->count() * 0.20))->last()
                              : 100;
        $fastCount       = $outByItem->filter(fn ($v) => $v >= $cutoff)->count();

        $movedIds        = StockOut::where('date', '>=', $ago)->distinct()->pluck('item_id');
        $slowCount       = Item::where('status', 'active')->whereNotIn('master_id', $movedIds)->count();

        return compact('turnover', 'fastCount', 'slowCount');
    }
}
