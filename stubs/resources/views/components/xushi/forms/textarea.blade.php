@props([
    'color'       => 'base',
    'rows'        => 4,
    'value'       => null,
    'placeholder' => null,
    'disabled'    => false,
    'readonly'    => false,
    'invalid'     => false,
    'resize'      => 'vertical',
    'padding'     => null,
    'radius'      => 'var(--xushi-radius-field)',
    'shadow'      => null,
    'margin'      => null,
    'border'      => 'var(--xushi-border-field)',
    'bordermode' => null, // solid (default), dashed, dotted, double
    'bordercolor' => null,
])

@once
<style>
    .xushi-textarea {
        display: block;
        width: 100%;
        min-height: 80px;
        box-sizing: border-box;
        font-family: var(--xushi-font-family);
        font-size: var(--xushi-font-size-base);
        line-height: 1.5;
        color: var(--xushi-color-base-content);
        background-color: var(--xushi-color-base-foreground-plus);
        border-style: solid;
        border-color: var(--xushi-color-base-neutral);
        resize: vertical;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }
    .xushi-textarea:focus {
        outline: none;
        border-color: var(--xushi-color-accent);
        box-shadow: var(--xushi-effect-shadow), 0 0 0 1.5px color-mix(in oklch, var(--xushi-color-accent) 30%, transparent);
        background-color: color-mix(in oklch, var(--xushi-color-accent) 3%, transparent);
    }
    .xushi-textarea::placeholder {
        color: var(--xushi-color-base-content-subtle);
    }
    .xushi-textarea:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        resize: none;
    }
    .xushi-textarea[readonly] {
        opacity: 0.7;
        cursor: default;
    }
    .xushi-textarea.xushi-textarea--invalid {
        border-color: var(--xushi-color-danger);
    }
    .xushi-textarea.xushi-textarea--invalid:focus {
        border-color: var(--xushi-color-danger);
        box-shadow: var(--xushi-effect-shadow), 0 0 0 1.5px color-mix(in oklch, var(--xushi-color-danger) 30%, transparent);
        background-color: color-mix(in oklch, var(--xushi-color-danger) 3%, transparent);
    }
</style>
@endonce

@php
    $colorBorderMap = [
        'base'    => null, // uses CSS default --xushi-color-base-neutral
        'accent'  => 'var(--xushi-color-accent)',
        'success' => 'var(--xushi-color-success)',
        'danger'  => 'var(--xushi-color-danger)',
        'warning' => 'var(--xushi-color-warning)',
        'info'    => 'var(--xushi-color-info)',
    ];

    $borderColor = $invalid
        ? 'var(--xushi-color-danger)'
        : ($bordercolor ?? $colorBorderMap[$color] ?? null);

    $style = collect([
        'padding'       => $padding ?? '0.625rem 0.875rem',
        'border-radius' => $radius,
        'border-width'  => $border,
        'border-color'  => $borderColor,
        'border-style' => $bordermode ?? 'solid',
        'box-shadow'    => $shadow,
        'margin'        => $margin,
        'resize'        => $resize,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

{{-- Attributes pass through to the native element: wire:model, x-model, name, id, @input, @change, @blur --}}
<textarea
    class="xushi-textarea{{ $invalid ? ' xushi-textarea--invalid' : '' }}"
    style="{{ $style }}"
    rows="{{ $rows }}"
    @if($placeholder !== null) placeholder="{{ $placeholder }}" @endif
    @disabled($disabled)
    @if($readonly) readonly @endif
    @if($invalid)  aria-invalid="true" @endif
    {{ $attributes }}
>{{ $value ?? trim($slot) }}</textarea>