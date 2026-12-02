@props([
    'variant'     => 'soft',
    'color'       => 'base',
    'size'        => 'md',
    'src'         => null,
    'alt'         => null,
    'name'        => null,
    'radius'      => '999px',
    'shadow'      => null,
    'margin'      => null,
    'border'      => '0px',
    'bordercolor' => null,
])

@once
<style>
    .xushi-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        border-style: solid;
        box-sizing: border-box;
        font-family: var(--xushi-font-family);
        font-weight: var(--xushi-font-weight-med);
        user-select: none;
    }
    .xushi-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .xushi-avatar--xs { width: 1.5rem; height: 1.5rem; font-size: var(--xushi-font-size-xs); }
    .xushi-avatar--sm { width: 2rem;   height: 2rem;   font-size: var(--xushi-font-size-sm); }
    .xushi-avatar--md { width: 2.5rem; height: 2.5rem; font-size: var(--xushi-font-size-base); }
    .xushi-avatar--lg { width: 3rem;   height: 3rem;   font-size: var(--xushi-font-size-lg); }
    .xushi-avatar--xl { width: 4rem;   height: 4rem;   font-size: var(--xushi-font-size-xl); }
    .xushi-avatar--2xl { width: 5rem;  height: 5rem;   font-size: 1.5rem; }
</style>
@endonce

@php
    $colorMap = [
        'base'    => [
            'solid' => ['background' => 'var(--xushi-color-base-neutral)',                                                   'color' => 'var(--xushi-color-base-content)'],
            'soft'  => ['background' => 'var(--xushi-color-base-neutral)',                                                   'color' => 'var(--xushi-color-base-content)'],
        ],
        'accent'  => [
            'solid' => ['background' => 'var(--xushi-color-accent)',                                                         'color' => 'var(--xushi-color-accent-content)'],
            'soft'  => ['background' => 'color-mix(in oklch, var(--xushi-color-accent) 18%, transparent)',                   'color' => 'var(--xushi-color-accent)'],
        ],
        'success' => [
            'solid' => ['background' => 'var(--xushi-color-success)',                                                        'color' => 'var(--xushi-color-success-content)'],
            'soft'  => ['background' => 'color-mix(in oklch, var(--xushi-color-success) 18%, transparent)',                  'color' => 'var(--xushi-color-success)'],
        ],
        'danger'  => [
            'solid' => ['background' => 'var(--xushi-color-danger)',                                                         'color' => 'var(--xushi-color-danger-content)'],
            'soft'  => ['background' => 'color-mix(in oklch, var(--xushi-color-danger) 18%, transparent)',                   'color' => 'var(--xushi-color-danger)'],
        ],
        'warning' => [
            'solid' => ['background' => 'var(--xushi-color-warning)',                                                        'color' => 'var(--xushi-color-warning-content)'],
            'soft'  => ['background' => 'color-mix(in oklch, var(--xushi-color-warning) 18%, transparent)',                  'color' => 'var(--xushi-color-warning)'],
        ],
        'info'    => [
            'solid' => ['background' => 'var(--xushi-color-info)',                                                           'color' => 'var(--xushi-color-info-content)'],
            'soft'  => ['background' => 'color-mix(in oklch, var(--xushi-color-info) 18%, transparent)',                     'color' => 'var(--xushi-color-info)'],
        ],
    ];

    $resolved = $colorMap[$color][$variant]
        ?? $colorMap['base']['soft'];

    $label    = $name ?? $alt ?? '';
    $initials = collect(explode(' ', trim($label)))
        ->filter()
        ->map(fn($w) => strtoupper($w[0] ?? ''))
        ->take(2)
        ->join('');
    if ($initials === '') $initials = '?';

    $style = collect(array_merge($resolved, [
        'border-radius' => $radius,
        'box-shadow'    => $shadow,
        'margin'        => $margin,
        'border-width'  => $border,
        'border-color'  => $bordercolor,
    ]))->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<div
    class="xushi-avatar xushi-avatar--{{ $size }}"
    style="{{ $style }}"
    {{ $attributes }}
>
    @if($src !== null)
        <img src="{{ $src }}" alt="{{ $label }}">
    @elseif($slot->isNotEmpty())
        {{ $slot }}
    @else
        <span>{{ $initials }}</span>
    @endif
</div>