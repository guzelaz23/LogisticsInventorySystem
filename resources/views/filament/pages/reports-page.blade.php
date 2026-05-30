<x-filament-panels::page>
    <form wire:submit.prevent>
        {{ $this->form }}
    </form>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-filament::button
            wire:click="exportExcel"
            color="success"
            icon="heroicon-o-table-cells"
        >
            Export Excel (.xlsx)
        </x-filament::button>

        <x-filament::button
            wire:click="exportCsv"
            color="info"
            icon="heroicon-o-document-text"
        >
            Export CSV
        </x-filament::button>

        <x-filament::button
            wire:click="exportPdf"
            color="danger"
            icon="heroicon-o-document"
        >
            Export PDF
        </x-filament::button>
    </div>

    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg text-sm text-gray-600 dark:text-gray-400">
        <p class="font-semibold mb-2">Available Reports:</p>
        <ul class="list-disc list-inside space-y-1">
            <li><strong>Inventory Summary</strong> — All items with current stock, price, and value</li>
            <li><strong>Stock Movement</strong> — Stock in and out transactions by date range (Excel only, 2 sheets)</li>
            <li><strong>Low Stock Report</strong> — Items at or below minimum stock level</li>
        </ul>
    </div>
</x-filament-panels::page>
