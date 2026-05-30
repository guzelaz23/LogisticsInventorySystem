<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Widgets\ChartWidget;

class InventoryValueByCategoryChart extends ChartWidget
{
    protected static ?string $heading         = 'Inventory Value by Category';
    protected static ?string $description     = 'Total asset value grouped by business category';
    protected static ?int $sort               = 3;
    protected static ?string $maxHeight       = '380px';
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $rows = Item::join('categories', 'items.categories_id', '=', 'categories.categories_id')
            ->selectRaw('categories.code, SUM(items.current_stock * items.purchase_price) as total_value')
            ->groupBy('categories.code')
            ->get();

        $groups = [
            'Packaging Materials' => 0,
            'Office Supplies'     => 0,
            'IT Equipment'        => 0,
            'Warehouse Equipment' => 0,
            'Courier Equipment'   => 0,
            'Others'              => 0,
        ];

        foreach ($rows as $row) {
            $prefix = substr($row->code, 0, 3);
            match (true) {
                in_array($prefix, ['PKG', 'LBL']) => $groups['Packaging Materials'] += $row->total_value,
                $prefix === 'OFC'                 => $groups['Office Supplies']     += $row->total_value,
                $prefix === 'ITE'                 => $groups['IT Equipment']        += $row->total_value,
                $prefix === 'WHE'                 => $groups['Warehouse Equipment'] += $row->total_value,
                in_array($prefix, ['UNF', 'VHC']) => $groups['Courier Equipment']   += $row->total_value,
                default                           => $groups['Others']              += $row->total_value,
            };
        }

        $groups = array_filter($groups, fn ($v) => $v > 0);

        // Orange-based palette: primary for largest, dark navy for contrast, warm neutrals for rest
        $colorMap = [
            'Packaging Materials' => '#F97316',
            'Courier Equipment'   => '#1E293B',
            'Warehouse Equipment' => '#FDBA74',
            'IT Equipment'        => '#64748B',
            'Office Supplies'     => '#CBD5E1',
            'Others'              => '#E2E8F0',
        ];

        $colors = array_map(fn ($key) => $colorMap[$key] ?? '#F97316', array_keys($groups));

        return [
            'datasets' => [[
                'data'            => array_values($groups),
                'backgroundColor' => $colors,
                'borderWidth'     => 2,
                'borderColor'     => '#ffffff',
                'hoverOffset'     => 6,
            ]],
            'labels' => array_keys($groups),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels'   => [
                        'padding'         => 14,
                        'usePointStyle'   => true,
                        'pointStyleWidth' => 10,
                        'font'            => ['size' => 12],
                    ],
                ],
            ],
            'cutout' => '65%',
        ];
    }
}
