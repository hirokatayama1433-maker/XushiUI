@props([
    'variant' => 'body',
    'as'      => 'auto',
    'size'    => null,
    'color'   => null,
    'muted'   => false,
    'strong'  => false,
    'truncate' => false,
])

@once
<style>
    .xushi-text {
        color: var(--xushi-color-base-content);
        line-height: 1.6;
        margin: 0;
        font-family: inherit;
    }

    /* ── Variants ── */
    .xushi-text--body {
        font-size: var(--xushi-font-size-base);
    }

    .xushi-text--lead {
        font-size: var(--xushi-font-size-lg);
        line-height: 1.6;
        opacity: 0.85;
    }

    .xushi-text--sm {
        font-size: var(--xushi-font-size-sm);
        line-height: 1.5;
    }

    .xushi-text--xs {
        font-size: var(--xushi-font-size-xs);
        line-height: 1.5;
    }

    .xushi-text--caption {
        font-size: var(--xushi-font-size-xs);
        line-height: 1.4;
        opacity: 0.6;
    }

    .xushi-text--strong {
        font-size: var(--xushi-font-size-base);
        font-weight: var(--xushi-font-weight-bold);
    }

    .xushi-text--muted {
        color: var(--xushi-color-base-content-muted);
    }

    .xushi-text--code {
        font-family: ui-monospace, 'Cascadia Code', 'Fira Code', monospace;
        font-size: 0.875em;
        background: var(--xushi-color-base-foreground-plus);
        border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        padding: 0.125rem 0.375rem;
        border-radius: var(--xushi-radius-selector);
        line-height: 1.5;
    }

    .xushi-text--label {
        font-size: var(--xushi-font-size-sm);
        font-weight: var(--xushi-font-weight-med);
        line-height: 1.4;
    }

    /* ── Modifiers ── */
    .xushi-text--truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endonce

@php
    $resolvedTag = match(true) {
        $as !== 'auto'      => $as,
        $variant === 'code'   => 'code',
        $variant === 'caption'=> 'span',
        $variant === 'label'  => 'span',
        $variant === 'strong' => 'strong',
        default               => 'p',
    };

    $inlineStyle = collect([
        'color'       => $muted ? 'var(--xushi-color-base-content-muted)' : $color,
        'font-size'   => $size ? "var(--xushi-font-size-{$size})" : null,
        'font-weight' => $strong ? 'var(--xushi-font-weight-bold)' : null,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $classes = collect([
        'xushi-text',
        "xushi-text--{$variant}",
        $muted     ? 'xushi-text--muted'    : null,
        $truncate  ? 'xushi-text--truncate' : null,
    ])->filter()->implode(' ');
@endphp

<{{ $resolvedTag }}
    class="{{ $classes }}"
    @if($inlineStyle) style="{{ $inlineStyle }}" @endif
    {{ $attributes }}
>{{ $slot }}</{{ $resolvedTag }}>