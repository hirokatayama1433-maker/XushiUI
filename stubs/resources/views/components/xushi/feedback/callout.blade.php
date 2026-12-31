{{-- callout.blade.php --}}
@props([
    'variant' => 'soft',
    'color'   => 'base',
])

@once
<style>
    .xushi-callout {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        padding: 0.875rem 1rem;
        border-radius: var(--xushi-radius-box);
        border: var(--xushi-border-box) solid transparent;
        font-size: var(--xushi-font-size-sm);
        line-height: 1.6;
        box-sizing: border-box;
    }

    /* ── Header row ── */
    .xushi-callout-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .xushi-callout-icon {
        display: flex;
        flex-shrink: 0;
    }

    .xushi-callout-title {
        flex: 1;
        font-weight: var(--xushi-font-weight-bold);
        line-height: 1.4;
    }

    .xushi-callout-trailing {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        margin-left: auto;
    }

    /* ── Body ── */
    .xushi-callout-body {
        padding-left: 1.625rem;
        line-height: 1.6;
    }

    .xushi-callout:not(:has(.xushi-callout-icon)) .xushi-callout-body {
        padding-left: 0;
    }

    /* ── Actions ── */
    .xushi-callout-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-left: 1.625rem;
        margin-top: 0.25rem;
        flex-wrap: wrap;
    }

    .xushi-callout:not(:has(.xushi-callout-icon)) .xushi-callout-actions {
        padding-left: 0;
    }

    /* ── Soft ── */
    .xushi-callout--soft.xushi-callout--base    { background: var(--xushi-color-base-foreground-plus); color: var(--xushi-color-base-content); border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); }
    .xushi-callout--soft.xushi-callout--info    { background: color-mix(in oklch, var(--xushi-color-info)    10%, transparent); color: var(--xushi-color-info);    border-color: color-mix(in oklch, var(--xushi-color-info)    50%, transparent); }
    .xushi-callout--soft.xushi-callout--success { background: color-mix(in oklch, var(--xushi-color-success) 10%, transparent); color: var(--xushi-color-success); border-color: color-mix(in oklch, var(--xushi-color-success) 50%, transparent); }
    .xushi-callout--soft.xushi-callout--danger  { background: color-mix(in oklch, var(--xushi-color-danger)  10%, transparent); color: var(--xushi-color-danger);  border-color: color-mix(in oklch, var(--xushi-color-danger)  50%, transparent); }
    .xushi-callout--soft.xushi-callout--accent  { background: color-mix(in oklch, var(--xushi-color-accent)  10%, transparent); color: var(--xushi-color-accent);  border-color: color-mix(in oklch, var(--xushi-color-accent)  50%, transparent); }

    /* body stays readable in soft mode */
    .xushi-callout--soft .xushi-callout-body {
        color: var(--xushi-color-base-content);
        opacity: 0.85;
    }

    /* ── Outline ── */
    .xushi-callout--outline                        { background: transparent; color: var(--xushi-color-base-content); }
    .xushi-callout--outline.xushi-callout--base    { border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); }
    .xushi-callout--outline.xushi-callout--info    { border-color: var(--xushi-color-info);    }
    .xushi-callout--outline.xushi-callout--success { border-color: var(--xushi-color-success); }
    .xushi-callout--outline.xushi-callout--warning { border-color: var(--xushi-color-warning); }
    .xushi-callout--outline.xushi-callout--danger  { border-color: var(--xushi-color-danger);  }
    .xushi-callout--outline.xushi-callout--accent  { border-color: var(--xushi-color-accent);  }

    /* ── Solid ── */
    .xushi-callout--solid.xushi-callout--base    { background: var(--xushi-color-base-foreground); color: var(--xushi-color-base-content); }
    .xushi-callout--solid.xushi-callout--info    { background: var(--xushi-color-info);    color: var(--xushi-color-info-content);    }
    .xushi-callout--solid.xushi-callout--success { background: var(--xushi-color-success); color: var(--xushi-color-success-content); }
    .xushi-callout--solid.xushi-callout--warning { background: var(--xushi-color-warning); color: var(--xushi-color-warning-content); }
    .xushi-callout--solid.xushi-callout--danger  { background: var(--xushi-color-danger);  color: var(--xushi-color-danger-content);  }
    .xushi-callout--solid.xushi-callout--accent  { background: var(--xushi-color-accent);  color: var(--xushi-color-accent-content);  }

    /* ── Icon color (soft/outline) ── */
    .xushi-callout--soft.xushi-callout--info    .xushi-callout-icon,
    .xushi-callout--outline.xushi-callout--info    .xushi-callout-icon { color: var(--xushi-color-info);    }
    .xushi-callout--soft.xushi-callout--success .xushi-callout-icon,
    .xushi-callout--outline.xushi-callout--success .xushi-callout-icon { color: var(--xushi-color-success); }
    .xushi-callout--soft.xushi-callout--warning .xushi-callout-icon,
    .xushi-callout--outline.xushi-callout--warning .xushi-callout-icon { color: var(--xushi-color-warning); }
    .xushi-callout--soft.xushi-callout--danger  .xushi-callout-icon,
    .xushi-callout--outline.xushi-callout--danger  .xushi-callout-icon { color: var(--xushi-color-danger);  }
    .xushi-callout--soft.xushi-callout--accent  .xushi-callout-icon,
    .xushi-callout--outline.xushi-callout--accent  .xushi-callout-icon { color: var(--xushi-color-accent);  }
</style>
@endonce

<div
    {{ $attributes->class([
        'xushi-callout',
        "xushi-callout--{$variant}",
        "xushi-callout--{$color}",
    ]) }}
>
    @if ((!empty($icon) && $icon->isNotEmpty()) || (!empty($title) && $title->isNotEmpty()) || (!empty($trailing) && $trailing->isNotEmpty()))
        <div class="xushi-callout-header">
            @if (!empty($icon) && $icon->isNotEmpty())
                <span class="xushi-callout-icon">{{ $icon }}</span>
            @endif

            @if (!empty($title) && $title->isNotEmpty())
                <span class="xushi-callout-title">{{ $title }}</span>
            @endif

            @if (!empty($trailing) && $trailing->isNotEmpty())
                <div class="xushi-callout-trailing">{{ $trailing }}</div>
            @endif
        </div>
    @endif

    @if ($slot->isNotEmpty())
        <div class="xushi-callout-body">{{ $slot }}</div>
    @endif

    @if (!empty($actions) && $actions->isNotEmpty())
        <div class="xushi-callout-actions">{{ $actions }}</div>
    @endif
</div>