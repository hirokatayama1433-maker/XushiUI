@props([
    'variant' => 'soft',
    'color'   => 'info',
])

@once
<style>
    /* ── Base ── */
    .xushi-alert {
        display: flex;
        align-items: flex-start;
        gap: 0.625rem;
        padding: 0.75rem 1rem;
        border-radius: var(--xushi-radius-box);
        border: var(--xushi-border-box) solid transparent;
        font-size: var(--xushi-font-size-sm);
        line-height: 1.5;
    }

    /* ── Icon ── */
    .xushi-alert-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 0.1rem;
        width: 1rem;
        height: 1rem;
    }

    /* ── Content ── */
    .xushi-alert-content {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
        flex: 1;
        min-width: 0;
    }

    .xushi-alert-title {
        font-weight: var(--xushi-font-weight-bold);
        line-height: 1.4;
    }

    .xushi-alert-description {
        opacity: 0.85;
    }

    /* ── Trailing ── */
    .xushi-alert-trailing {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    /* ── Soft (default) ── */
    .xushi-alert--soft.xushi-alert--danger {
        background: color-mix(in oklch, var(--xushi-color-danger) 14%, transparent);
        color: var(--xushi-color-danger);
    }
    .xushi-alert--soft.xushi-alert--success {
        background: color-mix(in oklch, var(--xushi-color-success) 14%, transparent);
        color: var(--xushi-color-success);
    }
    .xushi-alert--soft.xushi-alert--warning {
        background: color-mix(in oklch, var(--xushi-color-warning) 18%, transparent);
        color: var(--xushi-color-warning);
    }
    .xushi-alert--soft.xushi-alert--info {
        background: color-mix(in oklch, var(--xushi-color-info) 16%, transparent);
        color: var(--xushi-color-info);
    }
    .xushi-alert--soft.xushi-alert--base {
        background: var(--xushi-color-base-foreground);
        color: var(--xushi-color-base-content);
        border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    /* ── Solid ── */
    .xushi-alert--solid.xushi-alert--danger {
        background: var(--xushi-color-danger);
        color: var(--xushi-color-danger-content);
    }
    .xushi-alert--solid.xushi-alert--success {
        background: var(--xushi-color-success);
        color: var(--xushi-color-success-content);
    }
    .xushi-alert--solid.xushi-alert--warning {
        background: var(--xushi-color-warning);
        color: var(--xushi-color-warning-content);
    }
    .xushi-alert--solid.xushi-alert--info {
        background: var(--xushi-color-info);
        color: var(--xushi-color-info-content);
    }
    .xushi-alert--solid.xushi-alert--base {
        background: var(--xushi-color-base-foreground);
        color: var(--xushi-color-base-content);
    }

    /* ── Outline ── */
    .xushi-alert--outline {
        background: transparent;
    }
    .xushi-alert--outline.xushi-alert--danger {
        color: var(--xushi-color-danger);
        border-color: var(--xushi-color-danger);
    }
    .xushi-alert--outline.xushi-alert--success {
        color: var(--xushi-color-success);
        border-color: var(--xushi-color-success);
    }
    .xushi-alert--outline.xushi-alert--warning {
        color: var(--xushi-color-warning);
        border-color: var(--xushi-color-warning);
    }
    .xushi-alert--outline.xushi-alert--info {
        color: var(--xushi-color-info);
        border-color: var(--xushi-color-info);
    }
    .xushi-alert--outline.xushi-alert--base {
        color: var(--xushi-color-base-content);
        border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
</style>
@endonce

<div
    {{ $attributes->class([
        'xushi-alert',
        "xushi-alert--{$variant}",
        "xushi-alert--{$color}",
    ]) }}
>
    @if (!empty($icon) && $icon->isNotEmpty())
        <span class="xushi-alert-icon">{{ $icon }}</span>
    @endif

    <div class="xushi-alert-content">
        @if (!empty($title) && $title->isNotEmpty())
            <p class="xushi-alert-title">{{ $title }}</p>
        @endif

        @if ($slot->isNotEmpty())
            <p class="xushi-alert-description">{{ $slot }}</p>
        @endif
    </div>

    @if (!empty($trailing) && $trailing->isNotEmpty())
        <div class="xushi-alert-trailing">{{ $trailing }}</div>
    @endif
</div>