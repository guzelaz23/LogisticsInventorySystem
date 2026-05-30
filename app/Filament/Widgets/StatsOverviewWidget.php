<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Filament\Widgets\Widget;

class StatsOverviewWidget extends Widget
{
    protected static string $view              = 'filament.widgets.kpi-cards';
    protected static ?int $sort                = 2;
    protected int | string | array $columnSpan = 'full';
    protected static bool $isLazy             = false;

    protected function getViewData(): array
    {
        $totalItems    = Item::where('status', 'active')->count();
        $newThisMonth  = Item::where('created_at', '>=', now()->startOfMonth())->count();
        $totalStock    = (int) Item::sum('current_stock');
        $lowStock      = Item::where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'min_stock')->count();
        $outOfStock    = Item::where('current_stock', '<=', 0)->count();
        $invValue      = (float) (Item::selectRaw('SUM(current_stock * purchase_price) as v')->value('v') ?? 0);

        $thisMonth     = now()->startOfMonth();
        $stockIn       = (int) StockIn::where('date', '>=', $thisMonth)->sum('quantity');
        $stockOut      = (int) StockOut::where('date', '>=', $thisMonth)->sum('quantity');
        $netChange     = $stockIn - $stockOut;
        $prevStock     = max(1, $totalStock - $netChange);
        $stockPct      = round($netChange / $prevStock * 100, 1);

        return [
            'cards' => [
                [
                    'label'       => 'Active Items (SKUs)',
                    'value'       => number_format($totalItems),
                    'description' => 'Total active inventory',
                    'trend'       => ($newThisMonth > 0 ? '+' . $newThisMonth . ' this month' : 'No new this month'),
                    'alert'       => null,
                    'type'        => 'items',
                ],
                [
                    'label'       => 'Total Stock Units',
                    'value'       => $this->abbr($totalStock),
                    'description' => 'Units across all items',
                    'trend'       => ($stockPct >= 0 ? '+' : '') . $stockPct . '% this month',
                    'alert'       => null,
                    'type'        => 'stock',
                ],
                [
                    'label'       => 'Inventory Value',
                    'value'       => $this->abbrRp($invValue),
                    'description' => 'Current total asset value',
                    'trend'       => 'Real-time valuation',
                    'alert'       => null,
                    'type'        => 'value',
                ],
                [
                    'label'       => 'Low Stock Items',
                    'value'       => number_format($lowStock),
                    'description' => 'At or below minimum level',
                    'trend'       => null,
                    'alert'       => $lowStock > 0 ? 'Needs attention' : 'All items healthy',
                    'alertOk'     => $lowStock === 0,
                    'type'        => 'low',
                ],
                [
                    'label'       => 'Out of Stock Items',
                    'value'       => number_format($outOfStock),
                    'description' => 'Currently unavailable',
                    'trend'       => null,
                    'alert'       => $outOfStock > 0 ? 'Urgent restock needed' : 'All items in stock',
                    'alertOk'     => $outOfStock === 0,
                    'type'        => 'outofstock',
                ],
            ],
        ];
    }

    private function abbr(int|float $n): string
    {
        $n = (float) $n;
        return match (true) {
            $n >= 1_000_000_000 => number_format($n / 1_000_000_000, 1) . ' B',
            $n >= 1_000_000     => number_format($n / 1_000_000, 1) . ' Jt',
            $n >= 1_000         => number_format($n / 1_000, 1) . ' K',
            default             => number_format((int) $n),
        };
    }

    private function abbrRp(float $n): string
    {
        return match (true) {
            $n >= 1_000_000_000_000 => 'Rp ' . number_format($n / 1_000_000_000_000, 1, '.', ',') . ' T',
            $n >= 1_000_000_000     => 'Rp ' . number_format($n / 1_000_000_000, 1, '.', ',') . ' M',
            $n >= 1_000_000         => 'Rp ' . number_format($n / 1_000_000, 1, '.', ',') . ' Jt',
            $n >= 1_000             => 'Rp ' . number_format($n / 1_000, 1, '.', ',') . ' Rb',
            default                 => 'Rp ' . number_format((int) $n, 0, '.', ','),
        };
    }
}
