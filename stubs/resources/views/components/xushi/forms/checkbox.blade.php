@props([
    'variant'  => 'outline',
    'color'    => 'accent',
    'checked'  => false,
    'disabled' => false,
    'radius'   => '5px',
    'shadow'   => null,
    'margin'   => null,
    'border'   => null,
])

@once
<style>
    .xushi-checkbox {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        user-select: none;
    }

    .xushi-checkbox--disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .xushi-checkbox-box {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: var(--xushi-size-selector);
        height: var(--xushi-size-selector);
        flex-shrink: 0;
        transition: background 120ms ease, border-color 120ms ease, color 120ms ease;
    }

    .xushi-checkbox-box input[type="checkbox"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
        margin: 0;
    }

    .xushi-checkbox-box svg {
        width: 65%;
        height: 65%;
        opacity: 0;
        transform: scale(0.6);
        transition: opacity 120ms ease, transform 120ms ease;
        pointer-events: none;
    }

    .xushi-checkbox-box svg.is-on {
        opacity: 1;
        transform: scale(1);
    }

    .xushi-checkbox-label {
        font-size: var(--xushi-font-size-base);
        color: var(--xushi-color-base-content);
        line-height: 1.4;
    }
</style>
@endonce

@php
    $borderBase = 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)';

    // Unchecked states per variant × color
    $colorMap = [
        'base' => [
            'outline'  => ['background' => 'var(--xushi-color-base-foreground)',      'color' => 'var(--xushi-color-base-content)', 'border-color' => $borderBase],
            'soft'     => ['background' => 'var(--xushi-color-base-foreground-plus)', 'color' => 'var(--xushi-color-base-content)', 'border-color' => 'transparent'],
            'ghost'    => ['background' => 'transparent',                             'color' => 'var(--xushi-color-base-content)', 'border-color' => 'transparent'],
        ],
        'accent' => [
            'outline'  => ['background' => 'var(--xushi-color-base-foreground)', 'color' => 'var(--xushi-color-accent)', 'border-color' => 'var(--xushi-color-accent)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-accent) 10%, transparent)', 'color' => 'var(--xushi-color-accent)', 'border-color' => 'color-mix(in oklch, var(--xushi-color-accent) 30%, transparent)'],
            'ghost'    => ['background' => 'transparent', 'color' => 'var(--xushi-color-accent)', 'border-color' => 'transparent'],
        ],
        'success' => [
            'outline'  => ['background' => 'var(--xushi-color-base-foreground)', 'color' => 'var(--xushi-color-success)', 'border-color' => 'var(--xushi-color-success)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-success) 10%, transparent)', 'color' => 'var(--xushi-color-success)', 'border-color' => 'color-mix(in oklch, var(--xushi-color-success) 30%, transparent)'],
            'ghost'    => ['background' => 'transparent', 'color' => 'var(--xushi-color-success)', 'border-color' => 'transparent'],
        ],
        'danger' => [
            'outline'  => ['background' => 'var(--xushi-color-base-foreground)', 'color' => 'var(--xushi-color-danger)', 'border-color' => 'var(--xushi-color-danger)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-danger) 10%, transparent)', 'color' => 'var(--xushi-color-danger)', 'border-color' => 'color-mix(in oklch, var(--xushi-color-danger) 30%, transparent)'],
            'ghost'    => ['background' => 'transparent', 'color' => 'var(--xushi-color-danger)', 'border-color' => 'transparent'],
        ],
        'warning' => [
            'outline'  => ['background' => 'var(--xushi-color-base-foreground)', 'color' => 'var(--xushi-color-warning)', 'border-color' => 'var(--xushi-color-warning)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-warning) 10%, transparent)', 'color' => 'var(--xushi-color-warning)', 'border-color' => 'color-mix(in oklch, var(--xushi-color-warning) 30%, transparent)'],
            'ghost'    => ['background' => 'transparent', 'color' => 'var(--xushi-color-warning)', 'border-color' => 'transparent'],
        ],
        'info' => [
            'outline'  => ['background' => 'var(--xushi-color-base-foreground)', 'color' => 'var(--xushi-color-info)', 'border-color' => 'var(--xushi-color-info)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-info) 10%, transparent)', 'color' => 'var(--xushi-color-info)', 'border-color' => 'color-mix(in oklch, var(--xushi-color-info) 30%, transparent)'],
            'ghost'    => ['background' => 'transparent', 'color' => 'var(--xushi-color-info)', 'border-color' => 'transparent'],
        ],
    ];

    // Checked (active) state — always solid fill
    $checkedMap = [
        'base'    => ['background' => 'var(--xushi-color-base-contrast)',  'color' => 'var(--xushi-color-base-contrast-content)', 'border-color' => 'var(--xushi-color-base-contrast)'],
        'accent'  => ['background' => 'var(--xushi-color-accent)',         'color' => 'var(--xushi-color-accent-content)',         'border-color' => 'var(--xushi-color-accent)'],
        'success' => ['background' => 'var(--xushi-color-success)',        'color' => 'var(--xushi-color-success-content)',        'border-color' => 'var(--xushi-color-success)'],
        'danger'  => ['background' => 'var(--xushi-color-danger)',         'color' => 'var(--xushi-color-danger-content)',         'border-color' => 'var(--xushi-color-danger)'],
        'warning' => ['background' => 'var(--xushi-color-warning)',        'color' => 'var(--xushi-color-warning-content)',        'border-color' => 'var(--xushi-color-warning)'],
        'info'    => ['background' => 'var(--xushi-color-info)',           'color' => 'var(--xushi-color-info-content)',           'border-color' => 'var(--xushi-color-info)'],
    ];

    $unchecked = $colorMap[$color][$variant] ?? $colorMap['accent']['outline'];
    $active    = $checkedMap[$color]         ?? $checkedMap['accent'];

    $resolved  = $checked ? $active : $unchecked;

    $boxStyle = collect(array_merge($resolved, [
        'border-radius' => $radius ?? 'var(--xushi-radius-selector)',
        'box-shadow'    => $shadow,
        'margin'        => $margin,
        'border-width'  => $border ?? 'var(--xushi-border-selector)',
        'border-style'  => 'solid',
    ]))->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $labelClasses = collect([
        'xushi-checkbox',
        $disabled ? 'xushi-checkbox--disabled' : '',
    ])->filter()->implode(' ');
@endphp

<label class="{{ $labelClasses }}" {{ $attributes->except(['name', 'value', 'id', 'class', 'style']) }}>
    <span
        class="xushi-checkbox-box"
        style="{{ $boxStyle }}"
        data-unchecked-bg="{{ $unchecked['background'] }}"
        data-unchecked-color="{{ $unchecked['color'] }}"
        data-unchecked-border="{{ $unchecked['border-color'] }}"
        data-checked-bg="{{ $active['background'] }}"
        data-checked-color="{{ $active['color'] }}"
        data-checked-border="{{ $active['border-color'] }}"
    >
        <input
            type="checkbox"
            @checked($checked)
            @disabled($disabled)
            onchange="
                const box = this.parentElement;
                const svg = box.querySelector('svg');
                const on = this.checked;
                box.style.background    = on ? box.dataset.checkedBg     : box.dataset.uncheckedBg;
                box.style.color         = on ? box.dataset.checkedColor   : box.dataset.uncheckedColor;
                box.style.borderColor   = on ? box.dataset.checkedBorder  : box.dataset.uncheckedBorder;
                svg.classList.toggle('is-on', on);
            "
            {{ $attributes->only(['name', 'value', 'id']) }}
        >
        <svg viewBox="0 0 16 16" aria-hidden="true" class="{{ $checked ? 'is-on' : '' }}">
            <path
                d="M3 8.5L6.5 12L13 4.5"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
    </span>
    @if($slot->isNotEmpty())
        <span class="xushi-checkbox-label">{{ $slot }}</span>
    @endif
</label>