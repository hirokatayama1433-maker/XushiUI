{{-- skeleton.blade.php --}}
@props([
    'variant' => 'line',
    'width'   => null,
    'height'  => null,
    'lines'   => 1,
])

@once
<style>
    .xushi-skeleton {
        position: relative;
        display: block;
        flex-shrink: 0;
        overflow: hidden;
        background: color-mix(in oklch, var(--xushi-color-base-neutral) 20%, transparent);
    }

    .xushi-skeleton::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            transparent 0%,
            color-mix(in oklch, var(--xushi-color-base-content) 6%, transparent) 50%,
            transparent 100%
        );
        animation: xushi-skeleton-shimmer 1.5s infinite;
    }

    @keyframes xushi-skeleton-shimmer {
        0%   { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* ── Variants ── */
    .xushi-skeleton--line   { width: 100%;     height: 1rem;   border-radius: var(--xushi-radius-selector); }
    .xushi-skeleton--text   { width: 100%;     height: 1rem;   border-radius: var(--xushi-radius-selector); }
    .xushi-skeleton--circle { width: 2.5rem;   height: 2.5rem; border-radius: 999px; }
    .xushi-skeleton--box    { width: 100%;     height: 8rem;   border-radius: var(--xushi-radius-box); }
</style>
@endonce

@php
    $sizeStyle = collect([
        'width'  => $width,
        'height' => $height,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

@if ($variant === 'text' && $lines > 1)
    <div {{ $attributes->class(['xushi-skeleton-group']) }} style="display:flex; flex-direction:column; gap:0.5rem;">
        @for ($i = 0; $i < $lines; $i++)
            <span
                class="xushi-skeleton xushi-skeleton--text"
                style="{{ $sizeStyle }}{{ $i === $lines - 1 ? ($sizeStyle ? '; width:75%' : 'width:75%') : '' }}"
                aria-hidden="true"
            ></span>
        @endfor
    </div>
@else
    <span
        {{ $attributes->class(['xushi-skeleton', "xushi-skeleton--{$variant}"]) }}
        style="{{ $sizeStyle }}"
        aria-hidden="true"
    ></span>
@endif