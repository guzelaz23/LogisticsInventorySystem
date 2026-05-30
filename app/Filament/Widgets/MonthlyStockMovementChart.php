<?php

namespace App\Filament\Widgets;

use App\Models\StockIn;
use App\Models\StockOut;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class MonthlyStockMovementChart extends ChartWidget
{
    protected static ?string $heading          = 'Monthly Stock Movement';
    protected static ?string $description      = 'Stock In vs Stock Out, last 12 months';
    protected static ?int $sort                = 4;
    protected static ?string $maxHeight        = '380px';
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $labels   = [];
        $stockIn  = [];
        $stockOut = [];

        for ($i = 11; $i >= 0; $i--) {
            $month      = Carbon::now()->subMonths($i);
            $labels[]   = $month->format('M Y');
            $stockIn[]  = (int) StockIn::whereYear('date', $month->year)->whereMonth('date', $month->month)->sum('quantity');
            $stockOut[] = (int) StockOut::whereYear('date', $month->year)->whereMonth('date', $month->month)->sum('quantity');
        }

        return [
            'datasets' => [
                [
                    'label'                => 'Stock In (Units)',
                    'data'                 => $stockIn,
                    'borderColor'          => '#F97316',
                    'backgroundColor'      => 'rgba(249,115,22,0.08)',
                    'borderWidth'          => 2,
                    'fill'                 => true,
                    'tension'              => 0.4,
                    'pointBackgroundColor' => '#F97316',
                    'pointRadius'          => 3,
                    'pointHoverRadius'     => 5,
                ],
                [
                    'label'                => 'Stock Out (Units)',
                    'data'                 => $stockOut,
                    'borderColor'          => '#1E293B',
                    'backgroundColor'      => 'rgba(30,41,59,0.06)',
                    'borderWidth'          => 2,
                    'fill'                 => true,
                    'tension'              => 0.4,
                    'pointBackgroundColor' => '#1E293B',
                    'pointRadius'          => 3,
                    'pointHoverRadius'     => 5,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                    'labels'   => [
                        'usePointStyle'   => true,
                        'pointStyleWidth' => 10,
                        'padding'         => 16,
                        'font'            => ['size' => 12],
                    ],
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid'        => ['color' => 'rgba(0,0,0,0.04)'],
                    'ticks'       => ['maxTicksLimit' => 6],
                ],
                'x' => [
                    'grid'  => ['display' => false],
                    'ticks' => ['maxTicksLimit' => 6],
                ],
            ],
        ];
    }
}
