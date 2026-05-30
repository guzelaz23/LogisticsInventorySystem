<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventorySummaryExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function query()
    {
        return Item::with(['category', 'supplier'])->orderBy('code');
    }

    public function headings(): array
    {
        return ['Code', 'Name', 'Category', 'Brand', 'Unit', 'Current Stock', 'Min Stock', 'Purchase Price', 'Inventory Value', 'Supplier', 'Status'];
    }

    public function map($item): array
    {
        return [
            $item->code,
            $item->name,
            $item->category?->name ?? '-',
            $item->brand ?? '-',
            $item->unit,
            $item->current_stock,
            $item->min_stock,
            $item->purchase_price,
            $item->current_stock * $item->purchase_price,
            $item->supplier?->name ?? '-',
            $item->status,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
