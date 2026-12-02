@props([
    'variant'      => 'solid',
    'color'        => 'base',
    'size'         => 'md',
    'href'         => null,
    'icon'         => null,
    'iconTrailing' => null,
    'padding'      => null,
    'radius'       => null,
    'shadow'       => null,
    'gap'          => null,
    'margin'       => null,
    'border'       => null,
    'bordercolor'  => null,
    'background'   => null,
    'textcolor'    => null,
    'fullwidth'    => false,
    'disabled'     => false,
])

@once
<style>
    .xushi-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: var(--xushi-gap-xs);
        height: var(--xushi-size-sm);
        padding: var(--xushi-pad-btn);
        border-radius: var(--xushi-radius-field);
        border: var(--xushi-border-field) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        background-color: var(--xushi-color-base-foreground-plus);
        color: var(--xushi-color-base-content);
        font-family: var(--xushi-font-family);
        font-size: var(--xushi-font-size-base);
        font-weight: var(--xushi-font-weight-med);
        cursor: pointer;
        white-space: nowrap;
        text-decoration: none;
        flex-shrink: 0;
        box-sizing: border-box;
        box-shadow: inset 0px 1px 0px rgba(255, 255, 255, 0.103), 0 1px 2px 0 rgba(0, 0, 0, 0.05), var(--xushi-effect-shadow);
        backdrop-filter: blur(var(--xushi-effect-blur));
        opacity: var(--xushi-effect-opacity);
        transition: all 0.1s;
    }
    .xushi-button:focus-visible {
        outline: 2px solid currentColor;
        outline-offset: 2px;
    }
    .xushi-button:not([disabled]):hover  { filter: brightness(1.08); }
    .xushi-button:not([disabled]):active { filter: brightness(0.95); transform: translateY(1px); }
    .xushi-button[disabled] {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
    .xushi-button--fullwidth { width: 100%; }
    .xushi-button--icon-only {
        padding: 0;
        aspect-ratio: 1 / 1;
        gap: 0;
    }
    .xushi-button-icon,
    .xushi-button-label,
    .xushi-button-trailing {
        display: inline-flex;
        align-items: center;
    }
</style>
@endonce

@php
    $border_base = 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)';

    $sizes = [
        'xs' => ['height' => 'var(--xushi-size-xs)', 'font-size' => 'var(--xushi-font-size-sm)'],
        'sm' => ['height' => 'var(--xushi-size-sm)', 'font-size' => 'var(--xushi-font-size-sm)'],
        'md' => ['height' => 'var(--xushi-size-md)', 'font-size' => 'var(--xushi-font-size-base)'],
        'lg' => ['height' => 'var(--xushi-size-lg)', 'font-size' => 'var(--xushi-font-size-lg)'],
    ];

    $sizeStyles = $sizes[$size] ?? $sizes['md'];

    $colorKey = $color === 'base' ? 'base' : $color;

    // Map color to the playground's semantic roles
    $colorTokenMap = [
        'base'     => ['bg' => 'var(--xushi-color-base-foreground-plus)',  'text' => 'var(--xushi-color-base-content)',          'border' => $border_base],
        'accent'   => ['bg' => 'var(--xushi-color-accent)',               'text' => 'var(--xushi-color-accent-content)',        'border' => 'color-mix(in srgb, var(--xushi-color-accent) calc(var(--xushi-effect-border-opacity) * 100%), transparent)'],
        'contrast' => ['bg' => 'var(--xushi-color-base-contrast)',         'text' => 'var(--xushi-color-base-contrast-content)',  'border' => 'var(--xushi-color-base-contrast)'],
        'filled'   => ['bg' => 'var(--xushi-color-base-foreground-plus)',  'text' => 'var(--xushi-color-base-content)',          'border' => $border_base],
    ];

    // Fallback for arbitrary named colors (danger, success, warning, info, secondary, etc.)
    $tokens = $colorTokenMap[$colorKey] ?? [
        'bg'     => "var(--xushi-color-{$colorKey})",
        'text'   => "var(--xushi-color-{$colorKey}-content)",
        'border' => "var(--xushi-color-{$colorKey})",
    ];

    $variantStyles = match($variant) {
        'solid'   => ['background-color' => $tokens['bg'],    'color' => $tokens['text'], 'border-color' => $tokens['border']],
        'soft'    => $colorKey === 'base'
                        ? ['background-color' => 'var(--xushi-color-base-neutral)',                                        'color' => 'var(--xushi-color-base-content)', 'border-color' => $border_base]
                        : ['background-color' => "color-mix(in oklch, {$tokens['bg']} 15%, transparent)",                 'color' => $tokens['bg'],                     'border-color' => "color-mix(in oklch, {$tokens['bg']} 30%, transparent)"],
        'outline' => $colorKey === 'base'
                        ? ['background-color' => 'transparent', 'color' => 'var(--xushi-color-base-content)', 'border-color' => $border_base]
                        : ['background-color' => 'transparent', 'color' => $tokens['bg'],                     'border-color' => $tokens['bg']],
        'ghost'   => $colorKey === 'base'
                        ? ['background-color' => 'transparent', 'color' => 'var(--xushi-color-base-content)', 'border-color' => 'transparent']
                        : ['background-color' => 'transparent', 'color' => $tokens['bg'],                     'border-color' => 'transparent'],
        'link'    => $colorKey === 'base'
                        ? ['background-color' => 'transparent', 'color' => 'var(--xushi-color-base-content)', 'border-color' => 'transparent', 'text-decoration' => 'underline']
                        : ['background-color' => 'transparent', 'color' => $tokens['bg'],                     'border-color' => 'transparent',  'text-decoration' => 'underline'],
        'dashed'  => $colorKey === 'base'
                        ? ['background-color' => 'transparent', 'color' => 'var(--xushi-color-base-content)', 'border-color' => $border_base,    'border-style' => 'dashed']
                        : ['background-color' => 'transparent', 'color' => $tokens['bg'],                     'border-color' => $tokens['bg'],   'border-style' => 'dashed'],
        default   => ['background-color' => $tokens['bg'],    'color' => $tokens['text'], 'border-color' => $tokens['border']],
    };

    // Override with explicit prop overrides
    if ($background)  $variantStyles['background-color'] = $background;
    if ($textcolor)   $variantStyles['color']            = $textcolor;
    if ($bordercolor) $variantStyles['border-color']     = $bordercolor;
    if ($border)      $variantStyles['border-width']     = $border;
    if ($shadow)      $variantStyles['box-shadow']       = $shadow;
    if ($margin)      $variantStyles['margin']           = $margin;
    if ($gap)         $variantStyles['gap']              = $gap;

    $hasLabel        = trim((string) $slot) !== '';
    $hasLeadingIcon  = $icon !== null || isset($iconslot);
    $hasTrailingIcon = $iconTrailing !== null || isset($trailing);
    $iconOnly        = !$hasLabel && ($hasLeadingIcon || $hasTrailingIcon);

    $inlineStyles = collect(array_merge(
        $sizeStyles,
        $variantStyles,
        [
            'padding'       => $padding ?? 'var(--xushi-pad-btn)',
            'border-radius' => $radius  ?? 'var(--xushi-radius-field)',
            'width'         => $iconOnly ? $sizeStyles['height'] : ($fullwidth ? '100%' : 'max-content'),
            'min-width'     => $iconOnly ? $sizeStyles['height'] : null,
        ]
    ))->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $classes = collect([
        'xushi-button',
        $iconOnly  ? 'xushi-button--icon-only'  : '',
        $fullwidth && !$iconOnly ? 'xushi-button--fullwidth' : '',
    ])->filter()->implode(' ');

    $tag = $href !== null ? 'a' : 'button';
@endphp

<{{ $tag }}
    class="{{ $classes }}"
    style="{{ $inlineStyles }}"
    @if($href !== null) href="{{ $href }}" @else type="button" @endif
    @if($disabled) disabled @endif
    {{ $attributes }}
>
    @if($icon !== null)
        <span class="xushi-button-icon"><xushi:icon name="{{ $icon }}" /></span>
    @elseif(isset($iconslot))
        <span class="xushi-button-icon">{{ $iconslot }}</span>
    @endif

    @if($hasLabel)
        <span class="xushi-button-label">{{ $slot }}</span>
    @endif

    @if($iconTrailing !== null)
        <span class="xushi-button-trailing"><xushi:icon :name="$iconTrailing" /></span>
    @elseif(isset($trailing))
        <span class="xushi-button-trailing">{{ $trailing }}</span>
    @endif
</{{ $tag }}>