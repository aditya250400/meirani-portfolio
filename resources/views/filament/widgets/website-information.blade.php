<x-filament-widgets::widget>
    <x-filament::section heading="Website Information">
        @php
            $rowStyle = 'display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:.55rem 0;border-bottom:1px solid rgba(128,128,128,.2)';
        @endphp
        <div>
            <div style="{{ $rowStyle }}">
                <span style="opacity:.7">Status freelance</span>
                <x-filament::badge :color="$open ? 'success' : 'gray'">
                    {{ $open ? ($availability ?: 'Open for freelance') : 'Tidak menerima proyek' }}
                </x-filament::badge>
            </div>
            <div style="{{ $rowStyle }}">
                <span style="opacity:.7">Active music</span>
                <span style="text-align:right;font-weight:500">
                    @if ($track)
                        {{ $track->title }}@if ($track->artist)<span style="opacity:.7"> · {{ $track->artist }}</span>@endif
                    @else
                        <span style="opacity:.6">Tidak ada</span>
                    @endif
                </span>
            </div>
            <div style="{{ $rowStyle }}">
                <span style="opacity:.7">Active brands</span>
                <span style="font-weight:600">{{ $brands }}</span>
            </div>
            <div style="{{ $rowStyle }};border-bottom:0">
                <span style="opacity:.7">Active social links</span>
                <span style="font-weight:600">{{ $links }}</span>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
