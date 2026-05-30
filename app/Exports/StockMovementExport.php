<?php

namespace App\Exports;

use App\Models\StockIn;
use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StockMovementExport implements WithMultipleSheets
{
    public function __construct(
        public readonly ?string $startDate = null,
        public readonly ?string $endDate   = null,
    ) {}

    public function sheets(): array
    {
        return [
            'Stock In'  => new StockInSheet($this->startDate, $this->endDate),
            'Stock Out' => new StockOutSheet($this->startDate, $this->endDate),
        ];
    }
}
