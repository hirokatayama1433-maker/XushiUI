@props([
    'variant'  => 'outline',
    'color'    => 'accent',
    'checked'  => false,
    'disabled' => false,
    'radius'   => null,
    'shadow'   => null,
    'margin'   => null,
    'border'   => null,
])

@once
<style>
    .xushi-radio {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        user-select: none;
    }

    .xushi-radio--disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .xushi-radio-box {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: var(--xushi-size-selector);
        height: var(--xushi-size-selector);
        border-radius: 50%;
        border-style: solid;
        flex-shrink: 0;
        transition: background 120ms ease, border-color 120ms ease, color 120ms ease;

        /* unchecked state from CSS vars set inline */
        background:   var(--xushi-radio-bg);
        color:        var(--xushi-radio-color);
        border-width: var(--xushi-radio-border-w);
        border-color: var(--xushi-radio-border-color);
    }

    /* checked state — pure CSS, no JS */
    .xushi-radio-box:has(input:checked) {
        background:   var(--xushi-radio-checked-bg);
        color:        var(--xushi-radio-checked-color);
        border-color: var(--xushi-radio-checked-border);
    }

    .xushi-radio-box::before {
        content: '';
        width: 38%;
        height: 38%;
        border-radius: 50%;
        background: currentColor;
        opacity: 0;
        transform: scale(0.4);
        transition: opacity 120ms ease, transform 120ms ease;
        pointer-events: none;
    }

    .xushi-radio-box:has(input:checked)::before {
        opacity: 1;
        transform: scale(1);
    }

    .xushi-radio-box input[type="radio"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
        margin: 0;
        border-radius: 50%;
    }

    .xushi-radio-label {
        font-size: var(--xushi-font-size-base);
        color: var(--xushi-color-base-content);
        line-height: 1.4;
    }
</style>
@endonce

@php
    $borderBase = 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)';

    $colorMap = [
        'base' => [
            'outline' => [
                'bg'             => 'var(--xushi-color-base-foreground)',
                'color'          => 'var(--xushi-color-base-content)',
                'border'         => $borderBase,
                'checked-bg'     => 'var(--xushi-color-base-contrast)',
                'checked-color'  => 'var(--xushi-color-base-contrast-content)',
                'checked-border' => 'var(--xushi-color-base-contrast)',
            ],
            'soft' => [
                'bg'             => 'var(--xushi-color-base-foreground-plus)',
                'color'          => 'var(--xushi-color-base-content)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-base-contrast)',
                'checked-color'  => 'var(--xushi-color-base-contrast-content)',
                'checked-border' => 'transparent',
            ],
            'ghost' => [
                'bg'             => 'transparent',
                'color'          => 'var(--xushi-color-base-content)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-base-contrast)',
                'checked-color'  => 'var(--xushi-color-base-contrast-content)',
                'checked-border' => 'transparent',
            ],
        ],
        'accent' => [
            'outline' => [
                'bg'             => 'var(--xushi-color-base-foreground)',
                'color'          => 'var(--xushi-color-accent)',
                'border'         => 'var(--xushi-color-accent)',
                'checked-bg'     => 'var(--xushi-color-accent)',
                'checked-color'  => 'var(--xushi-color-accent-content)',
                'checked-border' => 'var(--xushi-color-accent)',
            ],
            'soft' => [
                'bg'             => 'color-mix(in oklch, var(--xushi-color-accent) 10%, transparent)',
                'color'          => 'var(--xushi-color-accent)',
                'border'         => 'color-mix(in oklch, var(--xushi-color-accent) 30%, transparent)',
                'checked-bg'     => 'var(--xushi-color-accent)',
                'checked-color'  => 'var(--xushi-color-accent-content)',
                'checked-border' => 'var(--xushi-color-accent)',
            ],
            'ghost' => [
                'bg'             => 'transparent',
                'color'          => 'var(--xushi-color-accent)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-accent)',
                'checked-color'  => 'var(--xushi-color-accent-content)',
                'checked-border' => 'transparent',
            ],
        ],
        'success' => [
            'outline' => [
                'bg'             => 'var(--xushi-color-base-foreground)',
                'color'          => 'var(--xushi-color-success)',
                'border'         => 'var(--xushi-color-success)',
                'checked-bg'     => 'var(--xushi-color-success)',
                'checked-color'  => 'var(--xushi-color-success-content)',
                'checked-border' => 'var(--xushi-color-success)',
            ],
            'soft' => [
                'bg'             => 'color-mix(in oklch, var(--xushi-color-success) 10%, transparent)',
                'color'          => 'var(--xushi-color-success)',
                'border'         => 'color-mix(in oklch, var(--xushi-color-success) 30%, transparent)',
                'checked-bg'     => 'var(--xushi-color-success)',
                'checked-color'  => 'var(--xushi-color-success-content)',
                'checked-border' => 'var(--xushi-color-success)',
            ],
            'ghost' => [
                'bg'             => 'transparent',
                'color'          => 'var(--xushi-color-success)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-success)',
                'checked-color'  => 'var(--xushi-color-success-content)',
                'checked-border' => 'transparent',
            ],
        ],
        'danger' => [
            'outline' => [
                'bg'             => 'var(--xushi-color-base-foreground)',
                'color'          => 'var(--xushi-color-danger)',
                'border'         => 'var(--xushi-color-danger)',
                'checked-bg'     => 'var(--xushi-color-danger)',
                'checked-color'  => 'var(--xushi-color-danger-content)',
                'checked-border' => 'var(--xushi-color-danger)',
            ],
            'soft' => [
                'bg'             => 'color-mix(in oklch, var(--xushi-color-danger) 10%, transparent)',
                'color'          => 'var(--xushi-color-danger)',
                'border'         => 'color-mix(in oklch, var(--xushi-color-danger) 30%, transparent)',
                'checked-bg'     => 'var(--xushi-color-danger)',
                'checked-color'  => 'var(--xushi-color-danger-content)',
                'checked-border' => 'var(--xushi-color-danger)',
            ],
            'ghost' => [
                'bg'             => 'transparent',
                'color'          => 'var(--xushi-color-danger)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-danger)',
                'checked-color'  => 'var(--xushi-color-danger-content)',
                'checked-border' => 'transparent',
            ],
        ],
        'warning' => [
            'outline' => [
                'bg'             => 'var(--xushi-color-base-foreground)',
                'color'          => 'var(--xushi-color-warning)',
                'border'         => 'var(--xushi-color-warning)',
                'checked-bg'     => 'var(--xushi-color-warning)',
                'checked-color'  => 'var(--xushi-color-warning-content)',
                'checked-border' => 'var(--xushi-color-warning)',
            ],
            'soft' => [
                'bg'             => 'color-mix(in oklch, var(--xushi-color-warning) 10%, transparent)',
                'color'          => 'var(--xushi-color-warning)',
                'border'         => 'color-mix(in oklch, var(--xushi-color-warning) 30%, transparent)',
                'checked-bg'     => 'var(--xushi-color-warning)',
                'checked-color'  => 'var(--xushi-color-warning-content)',
                'checked-border' => 'var(--xushi-color-warning)',
            ],
            'ghost' => [
                'bg'             => 'transparent',
                'color'          => 'var(--xushi-color-warning)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-warning)',
                'checked-color'  => 'var(--xushi-color-warning-content)',
                'checked-border' => 'transparent',
            ],
        ],
        'info' => [
            'outline' => [
                'bg'             => 'var(--xushi-color-base-foreground)',
                'color'          => 'var(--xushi-color-info)',
                'border'         => 'var(--xushi-color-info)',
                'checked-bg'     => 'var(--xushi-color-info)',
                'checked-color'  => 'var(--xushi-color-info-content)',
                'checked-border' => 'var(--xushi-color-info)',
            ],
            'soft' => [
                'bg'             => 'color-mix(in oklch, var(--xushi-color-info) 10%, transparent)',
                'color'          => 'var(--xushi-color-info)',
                'border'         => 'color-mix(in oklch, var(--xushi-color-info) 30%, transparent)',
                'checked-bg'     => 'var(--xushi-color-info)',
                'checked-color'  => 'var(--xushi-color-info-content)',
                'checked-border' => 'var(--xushi-color-info)',
            ],
            'ghost' => [
                'bg'             => 'transparent',
                'color'          => 'var(--xushi-color-info)',
                'border'         => 'transparent',
                'checked-bg'     => 'var(--xushi-color-info)',
                'checked-color'  => 'var(--xushi-color-info-content)',
                'checked-border' => 'transparent',
            ],
        ],
    ];

    $t = $colorMap[$color][$variant] ?? $colorMap['accent']['outline'];

    $boxStyle = collect([
        '--xushi-radio-bg'             => $t['bg'],
        '--xushi-radio-color'          => $t['color'],
        '--xushi-radio-border-w'       => $border ?? 'var(--xushi-border-selector)',
        '--xushi-radio-border-color'   => $t['border'],
        '--xushi-radio-checked-bg'     => $t['checked-bg'],
        '--xushi-radio-checked-color'  => $t['checked-color'],
        '--xushi-radio-checked-border' => $t['checked-border'],
        'box-shadow'                   => $shadow,
        'margin'                       => $margin,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $labelClasses = collect([
        'xushi-radio',
        $disabled ? 'xushi-radio--disabled' : '',
    ])->filter()->implode(' ');
@endphp

<label class="{{ $labelClasses }}" {{ $attributes->except(['name', 'value', 'id', 'class', 'style']) }}>
    <span class="xushi-radio-box" style="{{ $boxStyle }}">
        <input
            type="radio"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->only(['name', 'value', 'id']) }}
        >
    </span>
    @if($slot->isNotEmpty())
        <span class="xushi-radio-label">{{ $slot }}</span>
    @endif
</label>