@props([
    'default'      => '',
    'defaultopen'  => '',
    'orientation'  => 'horizontal',
    'variant'      => 'underline',
    'color'        => null,
    'radius'       => null,
    'muted'        => false,
    'fill'         => false,
    'scrollable'   => false,
    'sticky'       => false,
    'stickyoffset' => '0px',
    'width'        => null,
    'height'       => null,
    'maxheight'    => null,
    'maxwidth'     => null,
    'background'   => null,
    'panelradius'  => null,
    'panelpadding' => null,
    'margin'       => null,
    'border'       => null,
    'title'        => null,
])

@once
<style>
    .xushi-tab {
        display: flex;
        align-items: stretch;
    }

    .xushi-tab-header {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        min-width: 0;
        overflow: visible;
        flex-shrink: 0;
    }

    .xushi-tab-titlebar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        min-width: 0;
    }

    .xushi-tab-title {
        flex-shrink: 0;
        font-weight: var(--xushi-font-weight-bold);
        font-size: var(--xushi-font-size-base);
        color: var(--xushi-color-base-content);
    }

    .xushi-tab-footer-slot {
        flex-shrink: 0;
    }

    .xushi-tab-list {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        flex-shrink: 0;
    }

    .xushi-tab-item {
        display: inline-flex;
        align-items: center;
        justify-content: start;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        font-size: var(--xushi-font-size-sm);
        font-weight: var(--xushi-font-weight-med);
        border-radius: var(--xushi-radius-selector);
        cursor: pointer;
        white-space: nowrap;
        transition: background 150ms ease, color 150ms ease, box-shadow 150ms ease;
        border: none;
        background: transparent;
        color: var(--xushi-color-base-content);
        text-decoration: none;
        font-family: inherit;
        line-height: 1;
    }

    .xushi-tab-item:hover {
        background: color-mix(in oklch, var(--xushi-color-base-content) 8%, transparent);
    }

    .xushi-tab-item[disabled] {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* ── panels ── */
    .xushi-tab-panels {
        flex: 1;
        min-width: 0;
        min-height: 0;
    }

    .xushi-tab-panel {
        width: 100%;
        height: 100%;
    }

    /* ── underline ── */
    .xushi-tab-list--underline {
        border-bottom: 2px solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        gap: 0;
        border-radius: 0;
        overflow: visible;
        padding-bottom: 2px;
        margin-bottom: -2px;
    }

    .xushi-tab-list--underline .xushi-tab-item {
        border-radius: 0;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .xushi-tab-list--underline .xushi-tab-item.is-active {
        border-bottom-color: var(--xushi-tab-accent);
        color: var(--xushi-tab-accent);
    }

    /* ── pill ── */
    .xushi-tab-list--pill .xushi-tab-item {
        border-radius: 9999px;
    }

    .xushi-tab-list--pill .xushi-tab-item.is-active {
        background: var(--xushi-tab-accent);
        color: var(--xushi-color-accent-content);
    }

    .xushi-tab-list--pill.xushi-tab-list--muted .xushi-tab-item:not(.is-active) {
        opacity: 0.6;
    }

    /* ── soft ── */
    .xushi-tab-list--soft .xushi-tab-item.is-active {
        background: color-mix(in oklch, var(--xushi-tab-accent) 15%, transparent);
        color: var(--xushi-tab-accent);
    }

    .xushi-tab-list--soft.xushi-tab-list--muted .xushi-tab-item:not(.is-active) {
        opacity: 0.6;
    }

    /* ── solid ── */
    .xushi-tab-list--solid .xushi-tab-item.is-active {
        background: var(--xushi-color-base-foreground-plus);
        color: var(--xushi-color-base-content);
        box-shadow: var(--xushi-effect-shadow);
    }

    .xushi-tab-list--solid.xushi-tab-list--muted .xushi-tab-item:not(.is-active) {
        opacity: 0.6;
    }

    /* ── segmented ── */
    .xushi-tab-list--segmented {
        background: var(--xushi-color-base-foreground-plus);
        border-radius: var(--xushi-radius-box);
        padding: 0.25rem;
        border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    .xushi-tab-list--segmented .xushi-tab-item {
        flex: 1;
        justify-content: center;
        border-radius: var(--xushi-radius-selector);
    }

    .xushi-tab-list--segmented .xushi-tab-item.is-active {
        background: var(--xushi-color-base-foreground);
        box-shadow: var(--xushi-effect-shadow);
        color: var(--xushi-color-base-content);
    }

    /* ── fill ── */
    .xushi-tab--fill .xushi-tab-list .xushi-tab-item {
        flex: 1 1 0;
        justify-content: center;
    }

    /* ── vertical ── */
    .xushi-tab--vertical {
        flex-direction: row;
    }

    .xushi-tab--horizontal {
        flex-direction: column;
    }

    .xushi-tab--vertical .xushi-tab-list {
        flex-direction: column;
        align-items: stretch;
        padding: 0.25rem 0;
        gap: 0.125rem;
    }

    .xushi-tab--vertical .xushi-tab-list--underline {
        border-bottom: none;
        border-right: 2px solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        overflow: unset;
        padding-bottom: 0;
        margin-bottom: 0;
        padding-right: 2px;
        margin-right: -2px;
    }

    .xushi-tab--vertical .xushi-tab-list--underline .xushi-tab-item {
        border-bottom: none;
        border-right: 2px solid transparent;
        margin-bottom: 0;
        margin-right: -2px;
    }

    .xushi-tab--vertical .xushi-tab-list--underline .xushi-tab-item.is-active {
        border-right-color: var(--xushi-tab-accent);
        color: var(--xushi-tab-accent);
    }

    .xushi-tab--vertical .xushi-tab-header {
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
    }

    .xushi-tab--vertical .xushi-tab-titlebar {
        justify-content: flex-start;
        padding: 0 0.5rem 0.25rem;
        flex-shrink: 0;
    }

    .xushi-tab--vertical .xushi-tab-nav {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .xushi-tab--vertical .xushi-tab-footer-slot {
        flex-shrink: 0;
        padding: 0.5rem;
    }

    /* muted inactive */
    .xushi-tab-list--muted .xushi-tab-item:not(.is-active) {
        opacity: 0.6;
    }
</style>
@endonce

@php
    $accentColor  = $color ?? 'var(--xushi-color-accent)';
    $initial      = $defaultopen ?: $default;
    $isVertical   = $orientation === 'vertical';

    $wrapperStyle = collect([
        'width'           => '100%',
        'height'          => $height,
        '--xushi-tab-accent' => $accentColor,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $listStyle = collect([
        'border-radius' => $variant === 'segmented' ? ($radius ?? null) : null,
        'position'      => $sticky ? 'sticky' : null,
        'top'           => $sticky ? $stickyoffset : null,
        'align-self'    => $sticky ? 'flex-start' : null,
        'overflow-x'    => ($scrollable && !$isVertical) ? 'auto' : null,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $panelsStyle = collect([
        'width'      => $width,
        'max-height' => $maxheight,
        'max-width'  => $maxwidth,
        'background' => $background,
        'border-radius' => $panelradius,
        'padding'    => $panelpadding,
        'margin'     => $margin,
        'border'     => $border,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<div
    x-data="{
        active: '{{ $initial }}',
        setActive(value) { this.active = value; },
        isActive(value)  { return this.active === value; },
    }"
    {{ $attributes->class([
        'xushi-tab',
        "xushi-tab--{$orientation}",
        'xushi-tab--fill' => $fill,
    ]) }}
    style="{{ $wrapperStyle }}"
>
    <div class="xushi-tab-header">

        @if ($title || (isset($footer) && !$isVertical))
            <div class="xushi-tab-titlebar">
                @if ($title)
                    <div class="xushi-tab-title">{{ $title }}</div>
                @endif
                @if (isset($footer) && !$isVertical)
                    <div class="xushi-tab-footer-slot">{{ $footer }}</div>
                @endif
            </div>
        @endif

        @if ($isVertical)
            <div class="xushi-tab-nav">
                <div
                    class="xushi-tab-list xushi-tab-list--{{ $variant }}{{ $muted ? ' xushi-tab-list--muted' : '' }}"
                    style="{{ $listStyle }}"
                    role="tablist"
                >{{ $tabs }}</div>
            </div>
            @if (isset($footer))
                <div class="xushi-tab-footer-slot">{{ $footer }}</div>
            @endif
        @else
            <div
                class="xushi-tab-list xushi-tab-list--{{ $variant }}{{ $muted ? ' xushi-tab-list--muted' : '' }}"
                style="{{ $listStyle }}"
                role="tablist"
            >{{ $tabs }}</div>
        @endif

    </div>

    <div class="xushi-tab-panels" style="{{ $panelsStyle }}">
        {{ $slot }}
    </div>
</div>