{{-- pagination.blade.php --}}
@props([
    'variant' => 'solid',
    'current' => 1,
    'total'   => 1,
    'href'    => null,
])

@once
<style>
    .xushi-pagination {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        flex-wrap: wrap;
    }

    .xushi-pagination-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2rem;
        height: 2rem;
        padding: 0 0.5rem;
        border-radius: var(--xushi-radius-selector);
        border: var(--xushi-border-box) solid transparent;
        font-size: var(--xushi-font-size-sm);
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: background 120ms ease, color 120ms ease, border-color 120ms ease;
        box-sizing: border-box;
        line-height: 1;
        background: transparent;
        color: var(--xushi-color-base-content);
        user-select: none;
    }

    .xushi-pagination-btn:disabled,
    .xushi-pagination-btn--disabled {
        opacity: 0.4;
        pointer-events: none;
        cursor: not-allowed;
    }

    .xushi-pagination-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2rem;
        height: 2rem;
        font-size: var(--xushi-font-size-sm);
        color: var(--xushi-color-base-content);
        opacity: 0.4;
        cursor: default;
        user-select: none;
    }

    /* ── Solid ── */
    .xushi-pagination--solid .xushi-pagination-btn {
        background: var(--xushi-color-base-foreground-plus);
        border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
    .xushi-pagination--solid .xushi-pagination-btn:not([disabled]):not(.xushi-pagination-btn--disabled):hover {
        background: color-mix(in oklch, var(--xushi-color-base-content) 8%, transparent);
    }
    .xushi-pagination--solid .xushi-pagination-btn--active {
        background: var(--xushi-color-accent);
        color: var(--xushi-color-accent-content);
        border-color: transparent;
    }

    /* ── Ghost ── */
    .xushi-pagination--ghost .xushi-pagination-btn:not([disabled]):not(.xushi-pagination-btn--disabled):hover {
        background: color-mix(in oklch, var(--xushi-color-base-content) 8%, transparent);
    }
    .xushi-pagination--ghost .xushi-pagination-btn--active {
        background: color-mix(in oklch, var(--xushi-color-accent) 15%, transparent);
        color: var(--xushi-color-accent);
    }

    /* ── Outline ── */
    .xushi-pagination--outline .xushi-pagination-btn {
        border-color: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
    .xushi-pagination--outline .xushi-pagination-btn:not([disabled]):not(.xushi-pagination-btn--disabled):hover {
        background: color-mix(in oklch, var(--xushi-color-base-content) 8%, transparent);
    }
    .xushi-pagination--outline .xushi-pagination-btn--active {
        color: var(--xushi-color-accent);
        border-color: var(--xushi-color-accent);
        background: transparent;
    }
</style>
@endonce

@php
    $pages = [];
    if ($total <= 7) {
        $pages = range(1, $total);
    } else {
        $pages[] = 1;
        if ($current > 3) $pages[] = '...';
        $start = max(2, $current - 1);
        $end   = min($total - 1, $current + 1);
        for ($i = $start; $i <= $end; $i++) $pages[] = $i;
        if ($current < $total - 2) $pages[] = '...';
        $pages[] = $total;
    }

    $tag     = $href ? 'a' : 'button';
    $pageUrl = fn($p) => $href ? str_replace('{page}', $p, $href) : '#';
@endphp

@if ($total > 1)
<nav
    aria-label="Pagination"
    x-data="{ current: {{ $current }} }"
    @xushi-page-change.window="current = $event.detail.page"
    {{ $attributes->class(['xushi-pagination', "xushi-pagination--{$variant}"]) }}
>
    {{-- Prev --}}
    <{{ $tag }}
        @if ($href) href="{{ $pageUrl($current - 1) }}" @else type="button" @endif
        @click="if (current > 1) { current--; $dispatch('xushi-page-change', { page: current }); }"
        :disabled="current <= 1"
        :class="current <= 1 ? 'xushi-pagination-btn xushi-pagination-btn--disabled' : 'xushi-pagination-btn'"
        aria-label="Previous page"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" style="width:1rem;height:1rem;">
            <path d="m15 6-6 6 6 6"/>
        </svg>
    </{{ $tag }}>

    {{-- Pages --}}
    @foreach ($pages as $page)
        @if ($page === '...')
            <span class="xushi-pagination-ellipsis" aria-hidden="true">…</span>
        @else
            <{{ $tag }}
                @if ($href) href="{{ $pageUrl($page) }}" @else type="button" @endif
                @click="current = {{ $page }}; $dispatch('xushi-page-change', { page: {{ $page }} })"
                :class="{{ $page }} === current ? 'xushi-pagination-btn xushi-pagination-btn--active' : 'xushi-pagination-btn'"
                aria-label="Page {{ $page }}"
                :aria-current="{{ $page }} === current ? 'page' : 'false'"
            >{{ $page }}</{{ $tag }}>
        @endif
    @endforeach

    {{-- Next --}}
    <{{ $tag }}
        @if ($href) href="{{ $pageUrl($current + 1) }}" @else type="button" @endif
        @click="if (current < {{ $total }}) { current++; $dispatch('xushi-page-change', { page: current }); }"
        :disabled="current >= {{ $total }}"
        :class="current >= {{ $total }} ? 'xushi-pagination-btn xushi-pagination-btn--disabled' : 'xushi-pagination-btn'"
        aria-label="Next page"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" style="width:1rem;height:1rem;">
            <path d="m9 6 6 6-6 6"/>
        </svg>
    </{{ $tag }}>
</nav>
@endif