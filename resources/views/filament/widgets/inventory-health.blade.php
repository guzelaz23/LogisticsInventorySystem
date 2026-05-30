<x-filament-widgets::widget>
    <div style="{{ $bgStyle }}; border-radius: 14px; padding: 28px 36px; border: 1px solid {{ $dividerColor }};">
        <div style="display: flex; align-items: center; gap: 0; flex-wrap: wrap;">

            {{-- Section 1: Status --}}
            <div style="display: flex; align-items: center; gap: 18px; flex: 1 1 240px; padding-right: 36px;">
                {{-- Circle icon --}}
                <div style="width: 68px; height: 68px; background: {{ $statusColor }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 14px {{ $statusColor }}55;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                    </svg>
                </div>
                <div>
                    <p style="font-size: 10px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: {{ $labelColor }}; margin: 0;">Inventory Health</p>
                    <p style="font-size: 30px; font-weight: 700; color: {{ $statusColor }}; margin: 3px 0 4px; line-height: 1.1;">{{ $healthStatus }}</p>
                    <p style="font-size: 12.5px; color: {{ $descColor }}; margin: 0; font-weight: 400;">{{ $healthDesc }}</p>
                </div>
            </div>

            {{-- Divider 1 --}}
            <div style="width: 1px; height: 64px; background: {{ $dividerColor }}; flex-shrink: 0; margin: 0 36px;"></div>

            {{-- Section 2: Availability Rate --}}
            <div style="flex: 0 1 auto; text-align: center; padding: 0 12px;">
                <p style="font-size: 44px; font-weight: 700; color: {{ $pctColor }}; margin: 0; line-height: 1.1;">{{ $availabilityRate }}%</p>
                <p style="font-size: 13px; font-weight: 600; color: #1E293B; margin: 4px 0 2px;">Availability Rate</p>
                <p style="font-size: 11.5px; color: {{ $subTextColor }}; margin: 0;">Stock availability overall</p>
            </div>

            {{-- Divider 2 --}}
            <div style="width: 1px; height: 64px; background: {{ $dividerColor }}; flex-shrink: 0; margin: 0 36px;"></div>

            {{-- Section 3: Last Updated --}}
            <div style="flex: 0 1 auto; text-align: right;">
                <p style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: {{ $labelColor }}; margin: 0;">Last Updated</p>
                <p style="font-size: 17px; font-weight: 700; color: #1E293B; margin: 5px 0 4px;">{{ $lastUpdated }}</p>
                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 5px;">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="{{ $subTextColor }}" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                    </svg>
                    <p style="font-size: 11.5px; color: {{ $subTextColor }}; margin: 0;">Automatic update</p>
                </div>
            </div>

        </div>
    </div>
</x-filament-widgets::widget>
