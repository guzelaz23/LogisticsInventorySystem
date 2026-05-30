<x-filament-widgets::widget>
    <div style="background: #FFFFFF; border-radius: 14px; padding: 20px; border: 1px solid #F1F5F9; box-shadow: 0 1px 4px rgba(0,0,0,0.06); height: 100%; display: flex; flex-direction: column;">

        {{-- Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0;">Recent Stock In</h3>
            <a href="/one/stock-ins" style="font-size: 12.5px; color: #F97316; font-weight: 600; text-decoration: none; letter-spacing: 0.01em;">View all</a>
        </div>

        {{-- List --}}
        <div style="flex: 1; display: flex; flex-direction: column; gap: 0;">
            @forelse($recentIn as $i => $txn)
                <div style="display: flex; align-items: center; gap: 12px; padding: 10px 0; {{ !$loop->last ? 'border-bottom: 1px solid #F8FAFC;' : '' }}">

                    {{-- Icon --}}
                    <div style="width: 36px; height: 36px; background: #FEF3E2; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                        </svg>
                    </div>

                    {{-- Content --}}
                    <div style="flex: 1; min-width: 0;">
                        <p style="font-size: 12.5px; font-weight: 700; color: #0F172A; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $txn->transaction_number }}
                        </p>
                        <p style="font-size: 12px; color: #374151; margin: 1px 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $txn->item?->name ?? 'Unknown Item' }}
                        </p>
                        <p style="font-size: 11px; color: #9CA3AF; margin: 1px 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $txn->date->format('d M Y') }}@if($txn->supplier) &middot; {{ $txn->supplier->name }}@endif
                        </p>
                    </div>

                    {{-- Qty --}}
                    <div style="text-align: right; flex-shrink: 0;">
                        <p style="font-size: 16px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.2;">{{ number_format($txn->quantity) }}</p>
                        <p style="font-size: 10.5px; color: #9CA3AF; margin: 0;">{{ $txn->item?->unit ?? 'Units' }}</p>
                    </div>

                </div>
            @empty
                <p style="font-size: 13px; color: #9CA3AF; text-align: center; padding: 20px 0;">No recent transactions.</p>
            @endforelse
        </div>

        {{-- Footer --}}
        <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #F1F5F9; text-align: center;">
            <a href="/one/stock-ins" style="font-size: 12.5px; color: #F97316; font-weight: 600; text-decoration: none;">View all stock in →</a>
        </div>

    </div>
</x-filament-widgets::widget>
