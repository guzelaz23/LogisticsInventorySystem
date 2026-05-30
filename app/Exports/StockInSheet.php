<?php

namespace App\Exports;

use App\Models\StockIn;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StockInSheet implements FromQuery, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    public function __construct(
        private ?string $startDate = null,
        private ?string $endDate   = null,
    ) {}

    public function title(): string { return 'Stock In'; }

    public function query()
    {
        return StockIn::with(['item', 'supplier'])
            ->when($this->startDate, fn ($q) => $q->where('date', '>=', $this->startDate))
            ->when($this->endDate,   fn ($q) => $q->where('date', '<=', $this->endDate))
            ->orderBy('date');
    }

    public function headings(): array
    {
        return ['Transaction No.', 'Date', 'Item Code', 'Item Name', 'Supplier', 'Quantity', 'Notes'];
    }

    public function map($row): array
    {
        return [
            $row->transaction_number,
            $row->date->format('Y-m-d'),
            $row->item?->code ?? '-',
            $row->item?->name ?? '-',
            $row->supplier?->name ?? '-',
            $row->quantity,
            $row->notes ?? '',
        ];
    }
}
