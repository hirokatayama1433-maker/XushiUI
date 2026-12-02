@props([
    'name'   => null,
    'size'   => 'md',
    'color'  => null,
    'stroke' => '2',
])

@php
    $paths = $name ? \Xushi\UI\Icons\IconMap::get($name) : null;

    $sizeMap = [
        'xs'  => '0.75rem',
        'sm'  => '0.875rem',
        'md'  => '1rem',
        'lg'  => '1.25rem',
        'xl'  => '1.5rem',
        '2xl' => '2rem',
    ];

    // Accept named size OR raw value (e.g. "1.5rem", "24px", "1em")
    $resolvedSize = $sizeMap[$size] ?? $size;
@endphp

@if ($paths)
<svg
    xmlns="http://www.w3.org/2000/svg"
    width="{{ $resolvedSize }}"
    height="{{ $resolvedSize }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="{{ $color ?? 'currentColor' }}"
    stroke-width="{{ $stroke }}"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    style="display:inline-block; vertical-align:middle; flex-shrink:0; {{ $color ? 'color:' . $color . ';' : '' }}"
    {{ $attributes }}
>
    {!! $paths !!}
</svg>
@endif