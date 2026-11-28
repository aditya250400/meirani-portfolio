@php
$palette = config('theme.palettes.' . $paletteKey);
$font = config('theme.fonts.' . $fontKey);
@endphp

@if ($palette && $font)
@php $c = $palette['colors']; @endphp
<link rel="stylesheet" href="{{ $font['url'] }}">

<div wire:key="theme-preview-{{ $paletteKey }}-{{ $fontKey }}"
    style="border-radius:12px;padding:24px;color:{{ $c['ink'] }};font-family:'{{ $font['sans'] }}',sans-serif;
                background:linear-gradient(135deg,{{ $c['bg-from'] }},{{ $c['bg-via'] }} 50%,{{ $c['bg-to'] }})">

    <div style="display:flex;gap:24px;align-items:center;flex-wrap:wrap">
        <div style="flex:1;min-width:220px">
            <div style="font-family:'{{ $font['display'] }}',sans-serif;font-weight:800;font-size:28px;line-height:1;
                            background:linear-gradient(90deg,{{ $c['rose'] }},{{ $c['lilac'] }});
                            -webkit-background-clip:text;background-clip:text;color:transparent">
                MEIRANI SITI FATIMAH
            </div>
            <p style="margin:8px 0 16px">AR Experience Developer · Creative Technologist</p>

            <span style="display:inline-block;padding:8px 16px;background:{{ $c['orchid'] }};color:#fff;
                             font-family:'{{ $font['display'] }}',sans-serif;font-weight:800">Explore my work</span>
            <span style="display:inline-block;padding:8px 16px;margin-left:8px;border:1px solid {{ $c['orchid'] }};
                             color:{{ $c['orchid'] }};background:rgba(255,255,255,.3);
                             font-family:'{{ $font['display'] }}',sans-serif;font-weight:800">Listen ♪</span>
        </div>

        <div style="position:relative;width:96px;height:96px">
            @foreach ([['top:0;left:0', 'petal'], ['top:0;right:0', 'petal'], ['bottom:0;left:0', 'lilac'], ['bottom:0;right:0', 'lilac']] as [$pos, $col])
            <div style="position:absolute;{{ $pos }};width:48%;height:48%;border-radius:32%;background:{{ $c[$col] }};opacity:.8"></div>
            @endforeach
        </div>
    </div>

    <div style="margin-top:20px;padding-top:16px;border-top:1px solid {{ $c['orchid'] }}55">
        <div style="font-family:'{{ $font['display'] }}',sans-serif;font-weight:800;font-size:20px;color:{{ $c['rose'] }}">Karya terbaru</div>
        <div style="font-size:14px;color:{{ $c['orchid'] }};font-weight:700">TikTok · 2025</div>
        <div style="font-size:14px">Saya membuat filter, lens, dan pengalaman AR yang bisa dicoba langsung di TikTok dan Snapchat</div>
    </div>
</div>
@endif