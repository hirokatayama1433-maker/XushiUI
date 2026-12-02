@props([
    'colspan'     => 1,
    'rowspan'     => 1,
    'title'       => null,
    'description' => null,
    'padding'     => null,
    'background'  => null,
    'border'      => null,
    'shadow'      => null,
    'radius'      => null,
    'margin'      => null,
    'overflow'    => 'hidden',
    'footeralign' => 'start',
])

@once('xushi-bento-panel-styles')
<style>
    .xushi-bento-panel {
        min-width: 0;
        min-height: 0;
        display: flex;
        flex-direction: column;
        background: var(--xushi-color-base-foreground);
        border-radius: var(--xushi-radius-box);
        box-shadow: var(--xushi-effect-shadow);
        border-style: solid;
        border-width: var(--xushi-border-box);
        border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        overflow: hidden;
    }

    .xushi-bento-panel-header {
        flex-shrink: 0;
        padding: var(--xushi-pad-card);
        padding-bottom: 0;
    }

    .xushi-bento-panel-title {
        line-height: 1.3;
    }

    .xushi-bento-panel-description {
        font-size: var(--xushi-font-size-sm);
        color: var(--xushi-color-base-content-muted);
        margin-top: 0.125rem;
        line-height: 1.4;
    }

    .xushi-bento-panel-body {
        flex: 1;
        min-height: 0;
        padding: var(--xushi-pad-card);
    }

    /* when there's a header above, body gets no top padding to avoid double gap */
    .xushi-bento-panel-header + .xushi-bento-panel-body {
        padding-top: 0.75rem;
    }

    .xushi-bento-panel-footer {
        flex-shrink: 0;
        padding: var(--xushi-pad-card);
        padding-top: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .xushi-bento-panel-footer--start  { justify-content: flex-start; }
    .xushi-bento-panel-footer--center { justify-content: center; }
    .xushi-bento-panel-footer--end    { justify-content: flex-end; }
    .xushi-bento-panel-footer--between { justify-content: space-between; }

    
</style>
@endonce

@php
    $hasHeader      = $title || $description || isset($header);
    $hasFooter      = isset($footer);
    $hasCustomHeader = isset($header);

    $style = collect([
        'padding'       => $hasHeader || $hasFooter ? null : $padding ?? 'var(--xushi-pad-card)',
        'background'    => $background,
        'border-width'  => $border,
        'box-shadow'    => $shadow,
        'border-radius' => $radius,
        'margin'        => $margin,
        'overflow'      => $overflow,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<div
    class="xushi-bento-panel"
    data-colspan="{{ $colspan }}"
    data-rowspan="{{ $rowspan }}"
    style="{{ $style }}"
    {{ $attributes }}
>
    {{-- Custom header slot takes full control of the top area --}}
    @if($hasCustomHeader)
        <div class="xushi-bento-panel-header">{{ $header }}</div>

    {{-- Title/description convenience props --}}
    @elseif($title || $description)
        <div class="xushi-bento-panel-header">
            @if($title)
                <div class="xushi-bento-panel-title">
                    <xushi:heading level="5">{{ $title }}</xushi:heading>
                </div>
            @endif
            @if($description)
                <div class="xushi-bento-panel-description">{{ $description }}</div>
            @endif
        </div>
    @endif

    {{-- Body --}}
    @if($slot->isNotEmpty())
        <div
            class="xushi-bento-panel-body"
            @if(!$hasHeader) style="padding: {{ $padding ?? 'var(--xushi-pad-card)' }};" @endif
        >
            {{ $slot }}
        </div>
    @endif

    {{-- Footer --}}
    @if($hasFooter)
        <div class="xushi-bento-panel-footer xushi-bento-panel-footer--{{ $footeralign }}">
            {{ $footer }}
        </div>
    @endif
</div>