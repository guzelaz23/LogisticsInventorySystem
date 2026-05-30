<?php

namespace App\Filament\Pages;

use App\Exports\InventorySummaryExport;
use App\Exports\StockMovementExport;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Maatwebsite\Excel\Facades\Excel;

class ReportsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $navigationLabel = 'Generate Reports';
    protected static ?int $navigationSort     = 1;
    protected static string $view             = 'filament.pages.reports-page';

    public ?string $report_type = 'inventory_summary';
    public ?string $start_date  = null;
    public ?string $end_date    = null;

    public function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Report Parameters')->schema([
                Select::make('report_type')
                    ->label('Report Type')
                    ->options([
                        'inventory_summary' => 'Inventory Summary',
                        'stock_movement'    => 'Stock Movement',
                        'low_stock'         => 'Low Stock Report',
                    ])
                    ->default('inventory_summary')
                    ->required()
                    ->live(),
                DatePicker::make('start_date')
                    ->label('Start Date')
                    ->visible(fn ($get) => in_array($get('report_type'), ['stock_movement'])),
                DatePicker::make('end_date')
                    ->label('End Date')
                    ->visible(fn ($get) => in_array($get('report_type'), ['stock_movement'])),
            ])->columns(3),
        ]);
    }

    public function exportExcel()
    {
        $type = $this->report_type;

        return match ($type) {
            'inventory_summary' => Excel::download(new InventorySummaryExport, 'inventory-summary.xlsx'),
            'stock_movement'    => Excel::download(new StockMovementExport($this->start_date, $this->end_date), 'stock-movement.xlsx'),
            'low_stock'         => Excel::download(new InventorySummaryExport, 'low-stock.xlsx'),
            default => Notification::make()->title('Unknown report type')->danger()->send(),
        };
    }

    public function exportCsv()
    {
        return match ($this->report_type) {
            'inventory_summary' => Excel::download(new InventorySummaryExport, 'inventory-summary.csv', \Maatwebsite\Excel\Excel::CSV),
            default             => Excel::download(new InventorySummaryExport, 'report.csv', \Maatwebsite\Excel\Excel::CSV),
        };
    }

    public function exportPdf()
    {
        $items = Item::with(['category', 'supplier'])
            ->when($this->report_type === 'low_stock', fn ($q) => $q->whereColumn('current_stock', '<=', 'min_stock'))
            ->orderBy('code')
            ->get();

        $pdf = Pdf::loadView('reports.inventory_summary', compact('items'))
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'inventory-summary.pdf'
        );
    }
}
