@props([
    'level'    => '1',
    'size'     => 'auto',
    'weight'   => null,
    'color'    => null,
    'margin'   => null,
    'align'    => null,
    'muted'    => false,
    'truncate' => false,
])

@once
<style>
    .xushi-heading {
        font-family: inherit;
        color: var(--xushi-color-base-content);
        margin: 0;
    }
</style>
@endonce

@php
    $tag = 'h' . clamp((int) $level, 1, 6);

    // Auto sizes per heading level — uses token scale where it matches,
    // raw values for sizes between tokens
    $autoSizes = [
        '1' => ['font-size' => '2rem',                          'line-height' => '1.2',  'letter-spacing' => '-0.025em', 'font-weight' => 'var(--xushi-font-weight-bold)'],
        '2' => ['font-size' => '1.5rem',                        'line-height' => '1.25', 'letter-spacing' => '-0.02em',  'font-weight' => 'var(--xushi-font-weight-bold)'],
        '3' => ['font-size' => 'var(--xushi-font-size-xl)',     'line-height' => '1.3',  'letter-spacing' => '-0.015em', 'font-weight' => 'var(--xushi-font-weight-bold)'],
        '4' => ['font-size' => 'var(--xushi-font-size-lg)',     'line-height' => '1.4',  'letter-spacing' => '-0.01em',  'font-weight' => 'var(--xushi-font-weight-bold)'],
        '5' => ['font-size' => 'var(--xushi-font-size-base)',   'line-height' => '1.5',  'letter-spacing' => '0',        'font-weight' => 'var(--xushi-font-weight-med)'],
        '6' => ['font-size' => 'var(--xushi-font-size-sm)',     'line-height' => '1.5',  'letter-spacing' => '0',        'font-weight' => 'var(--xushi-font-weight-med)'],
    ];

    // Explicit size overrides — token-aligned
    $explicitSizes = [
        'xs'  => ['font-size' => 'var(--xushi-font-size-xs)',   'line-height' => '1.5'],
        'sm'  => ['font-size' => 'var(--xushi-font-size-sm)',   'line-height' => '1.5'],
        'md'  => ['font-size' => 'var(--xushi-font-size-base)', 'line-height' => '1.5'],
        'lg'  => ['font-size' => 'var(--xushi-font-size-lg)',   'line-height' => '1.4'],
        'xl'  => ['font-size' => 'var(--xushi-font-size-xl)',   'line-height' => '1.3'],
        '2xl' => ['font-size' => '1.5rem',                      'line-height' => '1.25'],
        '3xl' => ['font-size' => '2rem',                        'line-height' => '1.2'],
    ];

    $sizing = $size === 'auto'
        ? ($autoSizes[(string) $level] ?? $autoSizes['1'])
        : ($explicitSizes[$size]       ?? $autoSizes[(string) $level]);

    // Weight prop overrides the size-default weight
    if ($weight) $sizing['font-weight'] = $weight;

    $resolvedColor = $muted
        ? 'var(--xushi-color-base-content-muted)'
        : ($color ?? 'var(--xushi-color-base-content)');

    $style = collect(array_merge($sizing, [
        'color'         => $resolvedColor,
        'margin'        => $margin,
        'text-align'    => $align,
        'overflow'      => $truncate ? 'hidden'   : null,
        'text-overflow' => $truncate ? 'ellipsis' : null,
        'white-space'   => $truncate ? 'nowrap'   : null,
    ]))->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<{{ $tag }}
    class="xushi-heading"
    style="{{ $style }}"
    {{ $attributes }}
>{{ $slot }}</{{ $tag }}>