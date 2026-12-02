@props([
    'position' => 'left',
    'width'    => null,
    'height'   => null,
    'padding'  => null,
    'shadow'   => null,
])

@once
<style>
    .xushi-drawer-panel {
        position: fixed;
        z-index: var(--xushi-z-drawer, 900);
        background: var(--xushi-color-base-foreground);
        overflow-y: auto;
        box-sizing: border-box;
        pointer-events: all;
        box-shadow: var(--xushi-effect-shadow);
        padding: 1.5rem;
    }

    .xushi-drawer-panel--left {
        top: 0; left: 0;
        height: 100%;
        width: 320px;
        max-width: 90vw;
        border-right: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    .xushi-drawer-panel--right {
        top: 0; right: 0;
        height: 100%;
        width: 320px;
        max-width: 90vw;
        border-left: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    .xushi-drawer-panel--top {
        top: 0; left: 0;
        width: 100%;
        height: 320px;
        max-height: 90vh;
        border-bottom: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    .xushi-drawer-panel--bottom {
        bottom: 0; left: 0;
        width: 100%;
        height: 320px;
        max-height: 90vh;
        border-top: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    /* ── Backdrop ── */
    .xushi-drawer-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }

    /* ── Transitions — backdrop ── */
    .xushi-drawer-backdrop-enter       { transition: opacity 200ms ease; }
    .xushi-drawer-backdrop-enter-start { opacity: 0; }
    .xushi-drawer-backdrop-enter-end   { opacity: 1; }
    .xushi-drawer-backdrop-leave       { transition: opacity 200ms ease; }
    .xushi-drawer-backdrop-leave-start { opacity: 1; }
    .xushi-drawer-backdrop-leave-end   { opacity: 0; }

    /* ── Transitions — panel ── */
    .xushi-drawer-panel-enter       { transition: transform 250ms cubic-bezier(0.32, 0.72, 0, 1); }
    .xushi-drawer-panel-enter-end   { transform: translate(0, 0) !important; }
    .xushi-drawer-panel-leave       { transition: transform 200ms cubic-bezier(0.32, 0.72, 0, 1); }
    .xushi-drawer-panel-leave-start { transform: translate(0, 0) !important; }

    .xushi-drawer-panel--left.xushi-drawer-panel-enter-start,
    .xushi-drawer-panel--left.xushi-drawer-panel-leave-end   { transform: translateX(-100%); }

    .xushi-drawer-panel--right.xushi-drawer-panel-enter-start,
    .xushi-drawer-panel--right.xushi-drawer-panel-leave-end  { transform: translateX(100%); }

    .xushi-drawer-panel--top.xushi-drawer-panel-enter-start,
    .xushi-drawer-panel--top.xushi-drawer-panel-leave-end    { transform: translateY(-100%); }

    .xushi-drawer-panel--bottom.xushi-drawer-panel-enter-start,
    .xushi-drawer-panel--bottom.xushi-drawer-panel-leave-end { transform: translateY(100%); }
</style>
@endonce

@php
    $panelStyle = collect([
        'width'      => $width,
        'height'     => $height,
        'padding'    => $padding,
        'box-shadow' => $shadow,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<div
    x-data="{
        open: false,
        _id: null,

        show() {
            this._id = Symbol();
            window.XushiOverlayStack?.push({ id: this._id, type: 'blocking', hide: () => this.hide() });
            this.open = true;
            document.body.style.overflow = 'hidden';
        },

        hide() {
            this.open = false;
            document.body.style.overflow = '';
            if (this._id) {
                window.XushiOverlayStack?.pop(this._id);
                this._id = null;
            }
        },
    }"
    style="display:contents;"
    {{ $attributes->except(['class', 'style']) }}
>
    {{-- Trigger — no wrapper div, renders directly in x-data scope --}}
    @isset($trigger)
        {{ $trigger }}
    @endisset

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            @keydown.window.escape="if (open) hide()"
            style="position:fixed; inset:0; z-index:var(--xushi-z-drawer, 900); pointer-events:none;"
        >
            {{-- Backdrop --}}
            <div
                x-show="open"
                x-transition:enter="xushi-drawer-backdrop-enter"
                x-transition:enter-start="xushi-drawer-backdrop-enter-start"
                x-transition:enter-end="xushi-drawer-backdrop-enter-end"
                x-transition:leave="xushi-drawer-backdrop-leave"
                x-transition:leave-start="xushi-drawer-backdrop-leave-start"
                x-transition:leave-end="xushi-drawer-backdrop-leave-end"
                class="xushi-drawer-backdrop"
                style="pointer-events:all;"
                @click="hide()"
            ></div>

            {{-- Panel --}}
            <div
                x-show="open"
                x-transition:enter="xushi-drawer-panel-enter"
                x-transition:enter-start="xushi-drawer-panel-enter-start"
                x-transition:enter-end="xushi-drawer-panel-enter-end"
                x-transition:leave="xushi-drawer-panel-leave"
                x-transition:leave-start="xushi-drawer-panel-leave-start"
                x-transition:leave-end="xushi-drawer-panel-leave-end"
                class="xushi-drawer-panel xushi-drawer-panel--{{ $position }}"
                style="pointer-events:all; {{ $panelStyle }}"
                @click.stop
            >
                {{ $slot }}
            </div>
        </div>
    </template>
</div>