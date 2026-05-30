<?php

namespace App\Filament\Widgets;

use App\Models\StockOut;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Str;

class TopConsumedItemsChart extends ChartWidget
{
    protected static ?string $heading          = 'Top 10 Most Consumed Items';
    protected static ?string $description      = 'Total units distributed across all branches, all time';
    protected static ?int $sort                = 9;
    protected static ?string $maxHeight        = '360px';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = StockOut::join('items', 'stock_outs.item_id', '=', 'items.master_id')
            ->selectRaw('items.name, items.code, SUM(stock_outs.quantity) as total_out')
            ->groupBy('items.master_id', 'items.name', 'items.code')
            ->orderByDesc('total_out')
            ->limit(10)
            ->get();

        $labels = $data->map(fn ($r) => Str::limit($r->name, 30))->toArray();
        $values = $data->pluck('total_out')->toArray();

        // Dark orange to light orange gradient — rank 1 most prominent
        $colors = [
            '#9A3412', '#C2410C', '#EA580C', '#F97316', '#FB923C',
            '#FDBA74', '#FED7AA', '#FFEDD5', '#FB923C', '#FDBA74',
        ];

        return [
            'datasets' => [[
                'label'           => 'Total Units Out',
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
                    'ticks'       => ['maxTicksLimit' => 6],
                ],
                'y' => [
                    'grid'  => ['display' => false],
                    'ticks' => ['font' => ['size' => 12]],
                ],
            ],
        ];
    }
}
