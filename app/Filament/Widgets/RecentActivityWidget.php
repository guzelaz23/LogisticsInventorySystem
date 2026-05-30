<?php

namespace App\Filament\Widgets;

use App\Models\StockIn;
use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget
{
    protected static string $view              = 'filament.widgets.recent-activity';
    protected static ?int $sort                = 5;
    protected int | string | array $columnSpan = 1;
    protected static bool $isLazy             = false;

    protected function getViewData(): array
    {
        $recentIn = StockIn::with(['item', 'supplier'])
            ->latest('date')
            ->latest('id')
            ->limit(5)
            ->get();

        return ['recentIn' => $recentIn];
    }
}
