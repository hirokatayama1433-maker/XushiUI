@props([
    'href'   => null,
    'active' => false,
    'name'   => null,
    'icon'   => null,
])

@once
<style>
    .xushi-navtreeitem {
        display: flex;
        align-items: center;
        width: 100%;
        height: 36px;
        font-size: 14px;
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
    onclick="Xushi.Sidebar.closeMobile()"
    {{ $attributes->class([
        'xushi-navtreeitem',
        'xushi-navtreeitem--active' => $active,
    ]) }}
>
    @if($icon)
        <div style="width:40px; height:40px; display:flex; justify-content:center; align-items:center; flex-shrink:0;">
            <xushi:icon name="{{ $icon }}" size="18px"/>
        </div>
    @endif

    <span style="flex:1; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
        {{ $name ?? $slot }}
    </span>
</{{ $tag }}>