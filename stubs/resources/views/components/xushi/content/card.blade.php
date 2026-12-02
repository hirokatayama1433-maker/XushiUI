@props([
    'variant'     => 'default',
    'color'       => 'base',
    'padding'     => null,
    'radius'      => null,
    'shadow'      => null,
    'margin'      => null,
    'border'      => null,
    'bordercolor' => null,
    'background'  => null,
    'textcolor'   => null,
    'title'       => null,
    'description' => null,
    'imgsrc'      => null,
    'imgalt'      => '',
    'imgheight'   => '200px',
    'sections'    => 'flush',
    'footeralign' => 'end', 
])

@once
<style>
    .xushi-card {
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        width: min-content;
        min-width: 500px;
        overflow: hidden;
    }
    .xushi-card-image img {
        width: 100%;
        display: block;
        object-fit: cover;
    }
    .xushi-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: var(--xushi-pad-card);
        border-bottom: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
    .xushi-card-body {
        flex: 1;
        padding: var(--xushi-pad-card);
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    .xushi-card-title {
        font-size: var(--xushi-font-size-lg);
        font-weight: var(--xushi-font-weight-bold);
        color: inherit;
        line-height: 1.3;
    }
    .xushi-card-description {
        font-size: var(--xushi-font-size-sm);
        color: inherit;
        opacity: 0.7;
        line-height: 1.5;
    }
    .xushi-card-content {
        margin-top: 0.5rem;
    }
    .xushi-card-footer {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: var(--xushi-pad-card);
        border-top: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
    .xushi-card-footer--start  { justify-content: flex-start; }
    .xushi-card-footer--center { justify-content: center; }
    .xushi-card-footer--end    { justify-content: flex-end; }
    .xushi-card-footer--between { justify-content: space-between; }
    /* sections=gap: space between header/body/footer */
    .xushi-card--sections-gap .xushi-card-header,
    .xushi-card--sections-gap .xushi-card-body,
    .xushi-card--sections-gap .xushi-card-footer {
        border: none;
    }
    .xushi-card--sections-gap {
        gap: 0.25rem;
    }
</style>
@endonce

@php
    $colorMap = [
        'base' => [
            'default'  => ['background' => 'var(--xushi-color-base-foreground)', 'color' => 'var(--xushi-color-base-content)',          'border-color' => 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)'],
            'soft'     => ['background' => 'var(--xushi-color-base-foreground)',       'color' => 'var(--xushi-color-base-content)',          'border-color' => 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)'],
            'outline'  => ['background' => 'transparent',                              'color' => 'var(--xushi-color-base-content)',          'border-color' => 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)'],
            'ghost'    => ['background' => 'transparent',                              'color' => 'var(--xushi-color-base-content)',          'border-color' => 'transparent'],
            'contrast' => ['background' => 'var(--xushi-color-base-contrast)',         'color' => 'var(--xushi-color-base-contrast-content)', 'border-color' => 'var(--xushi-color-base-contrast)'],
        ],
        'accent' => [
            'default'  => ['background' => 'var(--xushi-color-accent)',                                                'color' => 'var(--xushi-color-accent-content)',  'border-color' => 'var(--xushi-color-accent)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-accent) 10%, transparent)',          'color' => 'var(--xushi-color-accent)',           'border-color' => 'color-mix(in oklch, var(--xushi-color-accent) 30%, transparent)'],
            'outline'  => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-accent)',           'border-color' => 'var(--xushi-color-accent)'],
            'ghost'    => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-accent)',           'border-color' => 'transparent'],
            'contrast' => ['background' => 'var(--xushi-color-accent)',                                                'color' => 'var(--xushi-color-accent-content)',   'border-color' => 'var(--xushi-color-accent)'],
        ],
        'success' => [
            'default'  => ['background' => 'var(--xushi-color-success)',                                               'color' => 'var(--xushi-color-success-content)', 'border-color' => 'var(--xushi-color-success)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-success) 10%, transparent)',         'color' => 'var(--xushi-color-success)',          'border-color' => 'color-mix(in oklch, var(--xushi-color-success) 30%, transparent)'],
            'outline'  => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-success)',          'border-color' => 'var(--xushi-color-success)'],
            'ghost'    => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-success)',          'border-color' => 'transparent'],
            'contrast' => ['background' => 'var(--xushi-color-success)',                                               'color' => 'var(--xushi-color-success-content)',  'border-color' => 'var(--xushi-color-success)'],
        ],
        'danger' => [
            'default'  => ['background' => 'var(--xushi-color-danger)',                                                'color' => 'var(--xushi-color-danger-content)',  'border-color' => 'var(--xushi-color-danger)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-danger) 10%, transparent)',          'color' => 'var(--xushi-color-danger)',           'border-color' => 'color-mix(in oklch, var(--xushi-color-danger) 30%, transparent)'],
            'outline'  => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-danger)',           'border-color' => 'var(--xushi-color-danger)'],
            'ghost'    => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-danger)',           'border-color' => 'transparent'],
            'contrast' => ['background' => 'var(--xushi-color-danger)',                                                'color' => 'var(--xushi-color-danger-content)',   'border-color' => 'var(--xushi-color-danger)'],
        ],
        'warning' => [
            'default'  => ['background' => 'var(--xushi-color-warning)',                                               'color' => 'var(--xushi-color-warning-content)', 'border-color' => 'var(--xushi-color-warning)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-warning) 10%, transparent)',         'color' => 'var(--xushi-color-warning)',          'border-color' => 'color-mix(in oklch, var(--xushi-color-warning) 30%, transparent)'],
            'outline'  => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-warning)',          'border-color' => 'var(--xushi-color-warning)'],
            'ghost'    => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-warning)',          'border-color' => 'transparent'],
            'contrast' => ['background' => 'var(--xushi-color-warning)',                                               'color' => 'var(--xushi-color-warning-content)',  'border-color' => 'var(--xushi-color-warning)'],
        ],
        'info' => [
            'default'  => ['background' => 'var(--xushi-color-info)',                                                  'color' => 'var(--xushi-color-info-content)',    'border-color' => 'var(--xushi-color-info)'],
            'soft'     => ['background' => 'color-mix(in oklch, var(--xushi-color-info) 10%, transparent)',            'color' => 'var(--xushi-color-info)',             'border-color' => 'color-mix(in oklch, var(--xushi-color-info) 30%, transparent)'],
            'outline'  => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-info)',             'border-color' => 'var(--xushi-color-info)'],
            'ghost'    => ['background' => 'transparent',                                                              'color' => 'var(--xushi-color-info)',             'border-color' => 'transparent'],
            'contrast' => ['background' => 'var(--xushi-color-info)',                                                  'color' => 'var(--xushi-color-info-content)',     'border-color' => 'var(--xushi-color-info)'],
        ],
    ];

    $resolved = $colorMap[$color][$variant]
        ?? $colorMap['base']['default'];

    if ($background)  $resolved['background']   = $background;
    if ($textcolor)   $resolved['color']        = $textcolor;
    if ($bordercolor) $resolved['border-color'] = $bordercolor;

    $hasBody   = $title || $description || $slot->isNotEmpty();
    $hasHeader = isset($header);
    $hasFooter = isset($footer);
    $hasImage  = $imgsrc !== null;

    $style = collect(array_merge($resolved, [
        'border-radius' => $radius  ?? 'var(--xushi-radius-box)',
        'box-shadow'    => $shadow  ?? 'var(--xushi-effect-shadow)',
        'margin'        => $margin,
        'border-width'  => $border  ?? 'var(--xushi-border-box)',
        'border-style'  => 'solid',
    ]))->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $cardClasses = collect([
        'xushi-card',
        $sections === 'gap' ? 'xushi-card--sections-gap' : '',
    ])->filter()->implode(' ');
@endphp

<div
    class="{{ $cardClasses }}"
    style="{{ $style }}"
    {{ $attributes }}
>
    {{-- Image --}}
    @if($hasImage)
        <div class="xushi-card-image">
            <img src="{{ $imgsrc }}" alt="{{ $imgalt }}" style="height:{{ $imgheight }};">
        </div>
    @endif

    {{-- Named header slot --}}
    @if($hasHeader)
        <div class="xushi-card-header">{{ $header }}</div>
    @endif

    {{-- Body: title + description + slot --}}
    @if($hasBody)
        <div class="xushi-card-body" @if(!$hasHeader && !$hasImage) style="padding:{{ $padding ?? 'var(--xushi-pad-card)' }};" @endif>
            @if($title)
                <div class="xushi-card-title">{{ $title }}</div>
            @endif
            @if($description)
                <div class="xushi-card-description">{{ $description }}</div>
            @endif
            @if($slot->isNotEmpty())
                <div class="xushi-card-content">{{ $slot }}</div>
            @endif
        </div>
    @endif

    {{-- Named footer slot --}}
    @if($hasFooter)
        <div class="xushi-card-footer xushi-card-footer--{{ $footeralign }}">{{ $footer }}</div>
    @endif
</div>