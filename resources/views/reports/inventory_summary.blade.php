<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        h1   { font-size: 16px; margin-bottom: 2px; }
        p    { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th   { background: #1e293b; color: #fff; padding: 6px 8px; text-align: left; font-size: 10px; }
        td   { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) td { background: #f8fafc; }
        .badge-active   { background: #dcfce7; color: #166534; padding: 2px 6px; border-radius: 999px; font-size: 9px; }
        .badge-inactive { background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 999px; font-size: 9px; }
        .text-right { text-align: right; }
        .footer { margin-top: 16px; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <h1>ZAP Express Inventory System</h1>
    <p><strong>Inventory Summary Report</strong></p>
    <p>Generated: {{ now()->format('d M Y H:i') }}</p>
    <p>Total Items: {{ $items->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Unit</th>
                <th class="text-right">Stock</th>
                <th class="text-right">Min</th>
                <th class="text-right">Price (Rp)</th>
                <th class="text-right">Value (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->code }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category?->name ?? '-' }}</td>
                <td>{{ $item->brand ?? '-' }}</td>
                <td>{{ $item->unit }}</td>
                <td class="text-right">{{ number_format($item->current_stock) }}</td>
                <td class="text-right">{{ number_format($item->min_stock) }}</td>
                <td class="text-right">{{ number_format($item->purchase_price, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->current_stock * $item->purchase_price, 0, ',', '.') }}</td>
                <td><span class="badge-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">ZAP Express Inventory System — Confidential</div>
</body>
</html>
