{{-- menu-item.blade.php --}}
@props([
    'icon'     => null,
    'href'     => null,
    'color'    => 'base',
    'active'   => false,
    'disabled' => false,
])

@once
<style>
    .xushi-menu-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        padding: 0.4rem 0.5rem;
        border-radius: var(--xushi-radius-field);
        border: none;
        background: transparent;
        font-size: var(--xushi-font-size-sm);
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
        text-align: left;
        transition: background 120ms ease, color 120ms ease;
        white-space: nowrap;
        color: var(--xushi-color-base-content);
    }

    /* ── Colors ── */
    .xushi-menu-item--accent  { color: var(--xushi-color-accent);  }
    .xushi-menu-item--danger  { color: var(--xushi-color-danger);  }
    .xushi-menu-item--success { color: var(--xushi-color-success); }
    .xushi-menu-item--warning { color: var(--xushi-color-warning); }

    /* ── Hover ── */
    .xushi-menu-item--base:hover    { background: color-mix(in oklch, var(--xushi-color-base-content) 8%,  transparent); }
    .xushi-menu-item--accent:hover  { background: color-mix(in oklch, var(--xushi-color-accent)       12%, transparent); }
    .xushi-menu-item--danger:hover  { background: color-mix(in oklch, var(--xushi-color-danger)       10%, transparent); }
    .xushi-menu-item--success:hover { background: color-mix(in oklch, var(--xushi-color-success)      10%, transparent); }
    .xushi-menu-item--warning:hover { background: color-mix(in oklch, var(--xushi-color-warning)      10%, transparent); }

    /* ── Active ── */
    .xushi-menu-item--active {
        background: color-mix(in oklch, var(--xushi-color-base-content) 8%, transparent);
        font-weight: var(--xushi-font-weight-med);
    }

    /* ── Disabled ── */
    .xushi-menu-item:disabled,
    .xushi-menu-item--disabled {
        opacity: 0.45;
        pointer-events: none;
        cursor: not-allowed;
    }

    /* ── Icon ── */
    .xushi-menu-item-icon {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 1.25rem;
        height: 1.25rem;
        opacity: 0.75;
    }

    /* ── Label ── */
    .xushi-menu-item-label {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ── Right slot ── */
    .xushi-menu-item-right {
        flex-shrink: 0;
        opacity: 0.5;
        font-size: var(--xushi-font-size-xs);
        display: flex;
        align-items: center;
    }
</style>
@endonce

@php $tag = $href ? 'a' : 'button'; @endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    @if ($tag === 'button') type="button" @endif
    @if ($disabled) disabled @endif
    {{ $attributes->class([
        'xushi-menu-item',
        "xushi-menu-item--{$color}",
        'xushi-menu-item--active'   => $active,
        'xushi-menu-item--disabled' => $disabled,
    ]) }}
>
    @if ($icon)
        <span class="xushi-menu-item-icon">
            <xushi:icon name="{{ $icon }}" size="15px" />
        </span>
    @elseif (!empty($iconslot) && $iconslot->isNotEmpty())
        <span class="xushi-menu-item-icon">{{ $iconslot }}</span>
    @endif

    <span class="xushi-menu-item-label">{{ $slot }}</span>

    @if (!empty($right) && $right->isNotEmpty())
        <span class="xushi-menu-item-right">{{ $right }}</span>
    @endif
</{{ $tag }}>