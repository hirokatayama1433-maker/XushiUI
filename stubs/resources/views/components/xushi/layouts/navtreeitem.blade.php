@props([
    'href'   => null,
    'active' => false,
])

@once
<style>
    .xushi-navtreeitem {
        display: block;
        width: 100%;
        font-size: 14px;
        padding: 0.375rem 0.5rem;
        border-left: 1px solid var(--xushi-color-base-neutral);
        border-radius: var(--xushi-radius-field);
        transition: background 150ms ease, color 150ms ease;
        cursor: pointer;
        border: none;
        box-sizing: border-box;
        font-family: inherit;
        text-decoration: none;
        text-align: left;
        background: transparent;
        color: var(--xushi-color-base-content);
        white-space: nowrap;
    }

    .xushisidebar .xushi-navtreeitem {
        color: var(--xushi-color-sidebar-content, var(--xushi-color-base-content));
    }

    .xushi-navtreeitem:hover {
        background: var(--xushi-color-accent);
        color: var(--xushi-color-accent-content);
    }

    .xushi-navtreeitem.xushi-navtreeitem--active {
        background: var(--xushi-color-base-foreground);
        color: var(--xushi-color-accent);
    }
</style>
@endonce

@php $tag = $href !== null ? 'a' : 'button'; @endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    @if($tag === 'button') type="button" @endif
    {{ $attributes->class([
        'xushi-navtreeitem',
        'xushi-navtreeitem--active' => $active,
    ]) }}
>{{ $slot }}</{{ $tag }}>
