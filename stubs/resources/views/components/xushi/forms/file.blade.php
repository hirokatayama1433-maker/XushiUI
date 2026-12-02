@props([
    'variant'  => 'outline',
    'color'    => 'base',
    'accept'   => null,
    'multiple' => false,
    'disabled' => false,
    'radius'   => null,
    'shadow'   => null,
    'margin'   => null,
    'border'   => null,
])

@once
<style>
    .xushi-file {
        display: block;
        width: 100%;
        font-size: var(--xushi-font-size-sm);
        font-family: inherit;
        color: var(--xushi-color-base-content);
        cursor: pointer;
        box-sizing: border-box;
    }

    .xushi-file--disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .xushi-file::file-selector-button,
    .xushi-file::-webkit-file-upload-button {
        display: inline-flex;
        align-items: center;
        padding: 0 0.875rem;
        height: var(--xushi-size-field);
        font-size: var(--xushi-font-size-sm);
        font-family: inherit;
        font-weight: var(--xushi-font-weight-med);
        background: var(--xushi-file-btn-bg);
        color: var(--xushi-file-btn-color);
        border: none;
        border-right: var(--xushi-border-field) solid var(--xushi-file-btn-border);
        border-radius: calc(var(--xushi-radius-field) - var(--xushi-border-field));
        margin-right: 0.75rem;
        cursor: pointer;
        transition: background 150ms ease, color 150ms ease;
    }

    .xushi-file:hover:not(:disabled)::file-selector-button,
    .xushi-file:hover:not(:disabled)::-webkit-file-upload-button {
        filter: brightness(0.95);
    }

    .xushi-file:focus-within {
        outline: 2px solid var(--xushi-file-focus-color);
        outline-offset: 2px;
    }
</style>
@endonce

@php
    $borderBase = 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)';

    // btn-bg/color = the file-selector-button appearance
    // wrapper-bg/border = the outer input box
    $colorMap = [
        'base' => [
            'outline' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground)',
                'wrapper-border'=> $borderBase,
                'btn-bg'        => 'var(--xushi-color-base-foreground-plus)',
                'btn-color'     => 'var(--xushi-color-base-content)',
                'btn-border'    => $borderBase,
                'focus-color'   => 'var(--xushi-color-base-content)',
            ],
            'soft' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground-plus)',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-base-neutral) 20%, var(--xushi-color-base-foreground-plus))',
                'btn-color'     => 'var(--xushi-color-base-content)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-base-content)',
            ],
            'ghost' => [
                'wrapper-bg'    => 'transparent',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'var(--xushi-color-base-foreground-plus)',
                'btn-color'     => 'var(--xushi-color-base-content)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-base-content)',
            ],
        ],
        'accent' => [
            'outline' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground)',
                'wrapper-border'=> 'var(--xushi-color-accent)',
                'btn-bg'        => 'var(--xushi-color-accent)',
                'btn-color'     => 'var(--xushi-color-accent-content)',
                'btn-border'    => 'var(--xushi-color-accent)',
                'focus-color'   => 'var(--xushi-color-accent)',
            ],
            'soft' => [
                'wrapper-bg'    => 'color-mix(in oklch, var(--xushi-color-accent) 10%, transparent)',
                'wrapper-border'=> 'color-mix(in oklch, var(--xushi-color-accent) 30%, transparent)',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-accent) 20%, transparent)',
                'btn-color'     => 'var(--xushi-color-accent)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-accent)',
            ],
            'ghost' => [
                'wrapper-bg'    => 'transparent',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-accent) 15%, transparent)',
                'btn-color'     => 'var(--xushi-color-accent)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-accent)',
            ],
        ],
        'success' => [
            'outline' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground)',
                'wrapper-border'=> 'var(--xushi-color-success)',
                'btn-bg'        => 'var(--xushi-color-success)',
                'btn-color'     => 'var(--xushi-color-success-content)',
                'btn-border'    => 'var(--xushi-color-success)',
                'focus-color'   => 'var(--xushi-color-success)',
            ],
            'soft' => [
                'wrapper-bg'    => 'color-mix(in oklch, var(--xushi-color-success) 10%, transparent)',
                'wrapper-border'=> 'color-mix(in oklch, var(--xushi-color-success) 30%, transparent)',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-success) 20%, transparent)',
                'btn-color'     => 'var(--xushi-color-success)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-success)',
            ],
            'ghost' => [
                'wrapper-bg'    => 'transparent',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-success) 15%, transparent)',
                'btn-color'     => 'var(--xushi-color-success)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-success)',
            ],
        ],
        'danger' => [
            'outline' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground)',
                'wrapper-border'=> 'var(--xushi-color-danger)',
                'btn-bg'        => 'var(--xushi-color-danger)',
                'btn-color'     => 'var(--xushi-color-danger-content)',
                'btn-border'    => 'var(--xushi-color-danger)',
                'focus-color'   => 'var(--xushi-color-danger)',
            ],
            'soft' => [
                'wrapper-bg'    => 'color-mix(in oklch, var(--xushi-color-danger) 10%, transparent)',
                'wrapper-border'=> 'color-mix(in oklch, var(--xushi-color-danger) 30%, transparent)',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-danger) 20%, transparent)',
                'btn-color'     => 'var(--xushi-color-danger)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-danger)',
            ],
            'ghost' => [
                'wrapper-bg'    => 'transparent',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-danger) 15%, transparent)',
                'btn-color'     => 'var(--xushi-color-danger)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-danger)',
            ],
        ],
        'warning' => [
            'outline' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground)',
                'wrapper-border'=> 'var(--xushi-color-warning)',
                'btn-bg'        => 'var(--xushi-color-warning)',
                'btn-color'     => 'var(--xushi-color-warning-content)',
                'btn-border'    => 'var(--xushi-color-warning)',
                'focus-color'   => 'var(--xushi-color-warning)',
            ],
            'soft' => [
                'wrapper-bg'    => 'color-mix(in oklch, var(--xushi-color-warning) 10%, transparent)',
                'wrapper-border'=> 'color-mix(in oklch, var(--xushi-color-warning) 30%, transparent)',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-warning) 20%, transparent)',
                'btn-color'     => 'var(--xushi-color-warning)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-warning)',
            ],
            'ghost' => [
                'wrapper-bg'    => 'transparent',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-warning) 15%, transparent)',
                'btn-color'     => 'var(--xushi-color-warning)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-warning)',
            ],
        ],
        'info' => [
            'outline' => [
                'wrapper-bg'    => 'var(--xushi-color-base-foreground)',
                'wrapper-border'=> 'var(--xushi-color-info)',
                'btn-bg'        => 'var(--xushi-color-info)',
                'btn-color'     => 'var(--xushi-color-info-content)',
                'btn-border'    => 'var(--xushi-color-info)',
                'focus-color'   => 'var(--xushi-color-info)',
            ],
            'soft' => [
                'wrapper-bg'    => 'color-mix(in oklch, var(--xushi-color-info) 10%, transparent)',
                'wrapper-border'=> 'color-mix(in oklch, var(--xushi-color-info) 30%, transparent)',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-info) 20%, transparent)',
                'btn-color'     => 'var(--xushi-color-info)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-info)',
            ],
            'ghost' => [
                'wrapper-bg'    => 'transparent',
                'wrapper-border'=> 'transparent',
                'btn-bg'        => 'color-mix(in oklch, var(--xushi-color-info) 15%, transparent)',
                'btn-color'     => 'var(--xushi-color-info)',
                'btn-border'    => 'transparent',
                'focus-color'   => 'var(--xushi-color-info)',
            ],
        ],
    ];

    $t = $colorMap[$color][$variant] ?? $colorMap['base']['outline'];

    $style = collect([
        'background'            => $t['wrapper-bg'],
        'color'                 => 'var(--xushi-color-base-content)',
        'border-width'          => $border  ?? 'var(--xushi-border-field)',
        'border-style'          => 'solid',
        'border-color'          => $t['wrapper-border'],
        'border-radius'         => $radius  ?? 'var(--xushi-radius-field)',
        'box-shadow'            => $shadow,
        'margin'                => $margin,
        '--xushi-file-btn-bg'      => $t['btn-bg'],
        '--xushi-file-btn-color'   => $t['btn-color'],
        '--xushi-file-btn-border'  => $t['btn-border'],
        '--xushi-file-focus-color' => $t['focus-color'],
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $classes = collect([
        'xushi-input',
        'xushi-file',
        $disabled ? 'xushi-file--disabled' : '',
    ])->filter()->implode(' ');
@endphp

<input
    class="{{ $classes }}"
    style="{{ $style }}"
    type="file"
    @if($accept) accept="{{ $accept }}" @endif
    @if($multiple) multiple @endif
    @disabled($disabled)
    {{ $attributes }}
>