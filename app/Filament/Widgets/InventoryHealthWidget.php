<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Filament\Widgets\Widget;

class InventoryHealthWidget extends Widget
{
    protected static string $view              = 'filament.widgets.inventory-health';
    protected static ?int $sort                = 1;
    protected int | string | array $columnSpan = 'full';
    protected static bool $isLazy             = false;

    protected function getViewData(): array
    {
        $total      = Item::count();
        $active     = Item::where('status', 'active')->count();
        $outOfStock = Item::where('current_stock', '<=', 0)->count();
        $lowStock   = Item::where('current_stock', '>', 0)
                         ->whereColumn('current_stock', '<=', 'min_stock')
                         ->count();

        $available        = max(0, $active - $outOfStock);
        $availabilityRate = $active > 0 ? round($available / $active * 100, 1) : 100.0;

        $healthStatus = match (true) {
            $availabilityRate >= 97 => 'Excellent',
            $availabilityRate >= 90 => 'Good',
            $availabilityRate >= 75 => 'Warning',
            default                 => 'Critical',
        };

        $healthDesc = match ($healthStatus) {
            'Excellent' => 'Inventory availability is optimal',
            'Good'      => 'Inventory availability is satisfactory',
            'Warning'   => 'Some items need attention',
            default     => 'Critical items need immediate restocking',
        };

        $gradient = match ($healthStatus) {
            'Excellent' => 'background: linear-gradient(135deg, #059669 0%, #047857 100%)',
            'Good'      => 'background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%)',
            'Warning'   => 'background: linear-gradient(135deg, #D97706 0%, #B45309 100%)',
            default     => 'background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%)',
        };

        // For orange-theme "Excellent" keep the warm palette
        if ($healthStatus === 'Excellent') {
            $bgStyle         = 'background: #FEF3E2';
            $labelColor      = '#92400E';
            $statusColor     = '#F97316';
            $descColor       = '#78350F';
            $dividerColor    = '#FDE8C8';
            $pctColor        = '#F97316';
            $subTextColor    = '#92400E';
        } elseif ($healthStatus === 'Good') {
            $bgStyle         = 'background: #EFF6FF';
            $labelColor      = '#1E40AF';
            $statusColor     = '#2563EB';
            $descColor       = '#1D4ED8';
            $dividerColor    = '#BFDBFE';
            $pctColor        = '#2563EB';
            $subTextColor    = '#1E40AF';
        } elseif ($healthStatus === 'Warning') {
            $bgStyle         = 'background: #FFFBEB';
            $labelColor      = '#92400E';
            $statusColor     = '#D97706';
            $descColor       = '#B45309';
            $dividerColor    = '#FDE68A';
            $pctColor        = '#D97706';
            $subTextColor    = '#92400E';
        } else {
            $bgStyle         = 'background: #FEF2F2';
            $labelColor      = '#991B1B';
            $statusColor     = '#DC2626';
            $descColor       = '#B91C1C';
            $dividerColor    = '#FECACA';
            $pctColor        = '#DC2626';
            $subTextColor    = '#991B1B';
        }

        $inventoryValue = (float) (Item::selectRaw('SUM(current_stock * purchase_price) as total')->value('total') ?? 0);
        $thisMonth      = now()->startOfMonth();
        $stockInQty     = (int) StockIn::where('date', '>=', $thisMonth)->sum('quantity');
        $stockOutQty    = (int) StockOut::where('date', '>=', $thisMonth)->sum('quantity');

        return compact(
            'healthStatus', 'healthDesc', 'availabilityRate',
            'lowStock', 'outOfStock', 'total', 'inventoryValue',
            'stockInQty', 'stockOutQty',
            'bgStyle', 'labelColor', 'statusColor', 'descColor',
            'dividerColor', 'pctColor', 'subTextColor'
        ) + ['lastUpdated' => now()->format('d M Y, H:i')];
    }
}
