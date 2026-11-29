@php
    $brandColor = setting('primary_color', '#b45309');
    $faviconPath = setting('favicon_path');
    $faviconHref = $faviconPath
        ? (str_starts_with($faviconPath, 'data:') ? $faviconPath : asset($faviconPath))
        : null;
@endphp

@if($faviconHref)
    <link rel="icon" href="{{ $faviconHref }}">
@endif

<style>
    :root {
        --brand-primary: {{ $brandColor }};
        --brand-primary-dark: color-mix(in srgb, {{ $brandColor }} 80%, black);
        --brand-primary-light: color-mix(in srgb, {{ $brandColor }} 75%, white);
    }

    .text-amber-700, .text-amber-800 { color: var(--brand-primary) !important; }
    .dark .dark\:text-amber-400, .dark .dark\:text-amber-300 { color: var(--brand-primary-light) !important; }
    .bg-amber-700, .dark .dark\:bg-amber-700 { background-color: var(--brand-primary) !important; }
    .hover\:bg-amber-800:hover, .dark .dark\:hover\:bg-amber-600:hover { background-color: var(--brand-primary-dark) !important; }
    .border-amber-700, .dark .dark\:border-amber-500 { border-color: var(--brand-primary) !important; }
    .hover\:text-amber-700:hover, .hover\:text-amber-800:hover { color: var(--brand-primary) !important; }
</style>