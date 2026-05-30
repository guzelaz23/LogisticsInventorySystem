<x-filament-widgets::widget>
    <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px;">
        @foreach($cards as $card)
            @php
                $isAlert  = !empty($card['alert']) && empty($card['alertOk']);
                $alertOk  = !empty($card['alertOk']);
                $iconBg   = $isAlert ? '#FEF2F2' : '#FEF3E2';
                $iconStroke = $isAlert ? '#DC2626' : '#F97316';
            @endphp

            <div style="background: #FFFFFF; border-radius: 14px; padding: 20px 20px 16px; border: 1px solid #F1F5F9; box-shadow: 0 1px 4px rgba(0,0,0,0.06);">

                {{-- Icon + Label row --}}
                <div style="display: flex; align-items: flex-start; gap: 13px; margin-bottom: 14px;">
                    <div style="width: 44px; height: 44px; background: {{ $iconBg }}; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        @if($card['type'] === 'items')
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="{{ $iconStroke }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                            </svg>
                        @elseif($card['type'] === 'stock')
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="{{ $iconStroke }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        @elseif($card['type'] === 'value')
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="{{ $iconStroke }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                            </svg>
                        @elseif($card['type'] === 'low')
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="{{ $iconStroke }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                        @else
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="{{ $iconStroke }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                    </div>
                    <p style="font-size: 12px; color: #6B7280; font-weight: 500; margin: 0; line-height: 1.35; padding-top: 2px;">{{ $card['label'] }}</p>
                </div>

                {{-- Value --}}
                <p style="font-size: 28px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.15; letter-spacing: -0.5px;">{{ $card['value'] }}</p>

                {{-- Description --}}
                <p style="font-size: 12px; color: #94A3B8; margin: 5px 0 10px;">{{ $card['description'] }}</p>

                {{-- Trend or Alert --}}
                @if($card['trend'])
                    <div style="display: flex; align-items: center; gap: 4px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/>
                        </svg>
                        <span style="font-size: 12px; color: #16A34A; font-weight: 500;">{{ $card['trend'] }}</span>
                    </div>
                @elseif(!empty($card['alert']))
                    @if($alertOk)
                        <div style="display: flex; align-items: center; gap: 4px;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span style="font-size: 12px; color: #16A34A; font-weight: 500;">{{ $card['alert'] }}</span>
                        </div>
                    @else
                        <div style="display: flex; align-items: center; gap: 4px;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
                            </svg>
                            <span style="font-size: 12px; color: #DC2626; font-weight: 500;">{{ $card['alert'] }}</span>
                        </div>
                    @endif
                @endif

            </div>
        @endforeach
    </div>
</x-filament-widgets::widget>
