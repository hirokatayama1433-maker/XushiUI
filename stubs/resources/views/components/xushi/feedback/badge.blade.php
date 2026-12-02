{{-- badge.blade.php --}}
@props([
    'variant' => 'soft',
    'color'   => 'base',
    'size'    => 'md',
])

@once
<style>
    .xushi-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-weight: var(--xushi-font-weight-med);
        white-space: nowrap;
        border: var(--xushi-border-box) solid transparent;
        box-sizing: border-box;
        border-radius: var(--xushi-radius-selector);
    }

    .xushi-badge--sm { height: 1.25rem; font-size: 0.7rem;  padding: 0 0.4rem;   }
    .xushi-badge--md { height: 1.5rem;  font-size: 0.75rem; padding: 0 0.5rem;   }
    .xushi-badge--lg { height: 1.75rem; font-size: 0.8rem;  padding: 0 0.625rem; }

    /* ── Soft ── */
    .xushi-badge--soft.xushi-badge--accent   { background: color-mix(in oklch, var(--xushi-color-accent)  18%, transparent); color: var(--xushi-color-accent);   }
    .xushi-badge--soft.xushi-badge--danger   { background: color-mix(in oklch, var(--xushi-color-danger)  18%, transparent); color: var(--xushi-color-danger);   }
    .xushi-badge--soft.xushi-badge--success  { background: color-mix(in oklch, var(--xushi-color-success) 18%, transparent); color: var(--xushi-color-success);  }
    .xushi-badge--soft.xushi-badge--warning  { background: color-mix(in oklch, var(--xushi-color-warning) 18%, transparent); color: var(--xushi-color-warning);  }
    .xushi-badge--soft.xushi-badge--info     { background: color-mix(in oklch, var(--xushi-color-info)    18%, transparent); color: var(--xushi-color-info);     }
    .xushi-badge--soft.xushi-badge--base     { background: var(--xushi-color-base-foreground); color: var(--xushi-color-base-content); border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); }

    /* ── Solid ── */
    .xushi-badge--solid.xushi-badge--accent   { background: var(--xushi-color-accent);  color: var(--xushi-color-accent-content);  }
    .xushi-badge--solid.xushi-badge--danger   { background: var(--xushi-color-danger);  color: var(--xushi-color-danger-content);  }
    .xushi-badge--solid.xushi-badge--success  { background: var(--xushi-color-success); color: var(--xushi-color-success-content); }
    .xushi-badge--solid.xushi-badge--warning  { background: var(--xushi-color-warning); color: var(--xushi-color-warning-content); }
    .xushi-badge--solid.xushi-badge--info     { background: var(--xushi-color-info);    color: var(--xushi-color-info-content);    }
    .xushi-badge--solid.xushi-badge--base     { background: var(--xushi-color-base-foreground); color: var(--xushi-color-base-content); }

    /* ── Outline ── */
    .xushi-badge--outline { background: transparent; }
    .xushi-badge--outline.xushi-badge--accent   { color: var(--xushi-color-accent);  border-color: var(--xushi-color-accent);  }
    .xushi-badge--outline.xushi-badge--danger   { color: var(--xushi-color-danger);  border-color: var(--xushi-color-danger);  }
    .xushi-badge--outline.xushi-badge--success  { color: var(--xushi-color-success); border-color: var(--xushi-color-success); }
    .xushi-badge--outline.xushi-badge--warning  { color: var(--xushi-color-warning); border-color: var(--xushi-color-warning); }
    .xushi-badge--outline.xushi-badge--info     { color: var(--xushi-color-info);    border-color: var(--xushi-color-info);    }
    .xushi-badge--outline.xushi-badge--base     { color: var(--xushi-color-base-content); border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); }
</style>
@endonce

<span
    {{ $attributes->class([
        'xushi-badge',
        "xushi-badge--{$variant}",
        "xushi-badge--{$color}",
        "xushi-badge--{$size}",
    ]) }}
>
    @if (!empty($icon) && $icon->isNotEmpty())
        <span class="xushi-badge-icon">{{ $icon }}</span>
    @endif

    {{ $slot }}
</span>