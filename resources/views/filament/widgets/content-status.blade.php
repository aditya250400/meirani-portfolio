<x-filament-widgets::widget>
    <x-filament::section heading="Content Status">
        <div style="display:grid;gap:1.5rem;grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
            @foreach (['Projects' => $projects, 'Posts' => $posts] as $label => $d)
                @php $pct = $d['total'] ? round($d['published'] / $d['total'] * 100) : 0; @endphp
                <div>
                    <div style="font-size:.8rem;opacity:.7">{{ $label }}</div>
                    <div style="font-size:2rem;font-weight:700;line-height:1.2">{{ number_format($d['total']) }}</div>
                    <div style="height:6px;border-radius:99px;background:rgba(128,128,128,.25);margin:.6rem 0;overflow:hidden">
                        <div style="width:{{ $pct }}%;height:100%;background:#ec4899"></div>
                    </div>
                    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                        <x-filament::badge color="success">{{ $d['published'] }} published</x-filament::badge>
                        <x-filament::badge color="gray">{{ $d['draft'] }} draft</x-filament::badge>
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
