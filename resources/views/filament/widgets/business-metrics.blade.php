<x-filament-widgets::widget>
    <div style="background: #FFFFFF; border-radius: 14px; padding: 20px; border: 1px solid #F1F5F9; box-shadow: 0 1px 4px rgba(0,0,0,0.06); height: 100%; display: flex; flex-direction: column; gap: 0;">

        {{-- Header --}}
        <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0 0 16px;">Business Intelligence</h3>

        {{-- Metric rows --}}
        <div style="display: flex; flex-direction: column; gap: 12px; flex: 1;">

            {{-- Inventory Turnover --}}
            <div style="display: flex; align-items: center; gap: 14px; padding: 14px; background: #FAFAFA; border-radius: 10px; border: 1px solid #F1F5F9;">
                <div style="width: 40px; height: 40px; background: #EFF6FF; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <p style="font-size: 11px; color: #6B7280; font-weight: 500; margin: 0; text-transform: uppercase; letter-spacing: 0.05em;">Inventory Turnover</p>
                    <p style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 2px 0 1px; line-height: 1.1;">{{ $turnover }}x</p>
                    <p style="font-size: 11px; color: #94A3B8; margin: 0;">Total out per avg stock unit (12 months)</p>
                </div>
            </div>

            {{-- Fast Moving --}}
            <div style="display: flex; align-items: center; gap: 14px; padding: 14px; background: #FAFAFA; border-radius: 10px; border: 1px solid #F1F5F9;">
                <div style="width: 40px; height: 40px; background: #F0FDF4; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                    </svg>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <p style="font-size: 11px; color: #6B7280; font-weight: 500; margin: 0; text-transform: uppercase; letter-spacing: 0.05em;">Fast Moving Items</p>
                    <p style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 2px 0 1px; line-height: 1.1;">{{ number_format($fastCount) }}</p>
                    <p style="font-size: 11px; color: #94A3B8; margin: 0;">Top 20% SKUs by consumption volume</p>
                </div>
            </div>

            {{-- Slow Moving --}}
            <div style="display: flex; align-items: center; gap: 14px; padding: 14px; background: #FAFAFA; border-radius: 10px; border: 1px solid #F1F5F9;">
                <div style="width: 40px; height: 40px; background: {{ $slowCount > 20 ? '#FFFBEB' : '#F0FDF4' }}; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $slowCount > 20 ? '#D97706' : '#16A34A' }}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 6v6l3.5 3.5"/>
                    </svg>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <p style="font-size: 11px; color: #6B7280; font-weight: 500; margin: 0; text-transform: uppercase; letter-spacing: 0.05em;">Slow Moving Items</p>
                    <p style="font-size: 22px; font-weight: 700; color: {{ $slowCount > 20 ? '#D97706' : '#0F172A' }}; margin: 2px 0 1px; line-height: 1.1;">{{ number_format($slowCount) }}</p>
                    <p style="font-size: 11px; color: #94A3B8; margin: 0;">No stock movement in the last 12 months</p>
                </div>
            </div>

        </div>
    </div>
</x-filament-widgets::widget>
