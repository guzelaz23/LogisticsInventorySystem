<?php

namespace App\Filament\Widgets;

use App\Models\StockOut;
use Filament\Widgets\ChartWidget;

class TopBranchConsumptionChart extends ChartWidget
{
    protected static ?string $heading          = 'Top 5 Branches by Inventory Usage';
    protected static ?string $description      = 'Total units distributed per branch (all time)';
    protected static ?int $sort                = 7;
    protected static ?string $maxHeight        = '280px';
    protected int | string | array $columnSpan = 2;

    protected function getData(): array
    {
        $data = StockOut::join('branches', 'stock_outs.branch_id', '=', 'branches.id')
            ->selectRaw('branches.name, branches.city, SUM(stock_outs.quantity) as total_qty')
            ->groupBy('branches.id', 'branches.name', 'branches.city')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $labels = $data->map(fn ($r) => $r->city)->toArray();
        $values = $data->pluck('total_qty')->toArray();

        // Orange gradient: darkest for #1, lightest for #5
        $colors = ['#F97316', '#FB923C', '#FDBA74', '#FED7AA', '#FFEDD5'];

        return [
            'datasets' => [[
                'label'           => 'Units Out',
                'data'            => $values,
                'backgroundColor' => array_slice($colors, 0, count($values)),
                'borderRadius'    => 6,
                'borderWidth'     => 0,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins'   => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'grid'        => ['color' => 'rgba(0,0,0,0.04)'],
                    'ticks'       => ['maxTicksLimit' => 5],
                ],
                'y' => [
                    'grid' => ['display' => false],
                ],
            ],
        ];
    }
}
