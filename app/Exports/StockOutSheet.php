<?php

namespace App\Exports;

use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StockOutSheet implements FromQuery, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    public function __construct(
        private ?string $startDate = null,
        private ?string $endDate   = null,
    ) {}

    public function title(): string { return 'Stock Out'; }

    public function query()
    {
        return StockOut::with(['item', 'branch'])
            ->when($this->startDate, fn ($q) => $q->where('date', '>=', $this->startDate))
            ->when($this->endDate,   fn ($q) => $q->where('date', '<=', $this->endDate))
            ->orderBy('date');
    }

    public function headings(): array
    {
        return ['Transaction No.', 'Date', 'Item Code', 'Item Name', 'Branch', 'Requester', 'Quantity', 'Notes'];
    }

    public function map($row): array
    {
        return [
            $row->transaction_number,
            $row->date->format('Y-m-d'),
            $row->item?->code ?? '-',
            $row->item?->name ?? '-',
            $row->branch?->name ?? '-',
            $row->requester ?? '-',
            $row->quantity,
            $row->notes ?? '',
        ];
    }
}
