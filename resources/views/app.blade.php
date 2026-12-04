@php
$s = \App\Models\SiteSetting::current();
$p = config('theme.palettes.'.$s->theme_palette.'.colors');
$f = config('theme.fonts.'.$s->font_pair);

$styles = '';

foreach ($p as $k => $v) {
$styles .= "--c-{$k}: {$v}; ";
}

$styles .= "--f-display: '{$f['display']}'; ";
$styles .= "--f-sans: '{$f['sans']}';";
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="{{ $styles }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
        rel="icon"
        type="image/webp"
        href="{{ $s?->getFirstMediaUrl('favicon') ?: asset('favicon.webp') }}">
    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <!-- <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" /> -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ $f['url'] }}">

    <!-- Scripts -->
    @routes
    @viteReactRefresh
    @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>