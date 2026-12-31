@props([
    'size'           => 'md',
    'width'          => null,
    'height'         => null,
    'closeOnOutside' => true,
    'padding'        => null,
    'radius'         => null,
    'shadow'         => null,
])

@once
<style>
    .xushi-modal-panel {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: auto;
        background: var(--xushi-color-base-foreground);
        box-sizing: border-box;
        max-width: calc(100vw - 2rem);
        overflow-y: auto;
        border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        border-radius: var(--xushi-radius-box);
        box-shadow: var(--xushi-effect-shadow);
        padding: 1.5rem;
    }

    .xushi-modal-panel--xs   { width: clamp(15rem, 30vw, 30rem); max-height: min(60dvh, calc(100dvh - 2rem)); }
    .xushi-modal-panel--sm   { width: clamp(20rem, 50vw, 42rem); max-height: min(70dvh, calc(100dvh - 2rem)); }
    .xushi-modal-panel--md   { width: clamp(22rem, 70vw, 56rem); max-height: min(80dvh, calc(100dvh - 2rem)); }
    .xushi-modal-panel--lg   { width: clamp(24rem, 90vw, 72rem); max-height: min(88dvh, calc(100dvh - 2rem)); }
    .xushi-modal-panel--full { width: calc(100vw - 2rem);         max-height: calc(100dvh - 2rem); }
    .xushi-modal-panel--auto { width: fit-content;                max-height: calc(100dvh - 2rem); }

    .xushi-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }

    .xushi-modal-backdrop-enter       { transition: opacity 200ms ease; }
    .xushi-modal-backdrop-enter-start { opacity: 0; }
    .xushi-modal-backdrop-enter-end   { opacity: 1; }
    .xushi-modal-backdrop-leave       { transition: opacity 200ms ease; }
    .xushi-modal-backdrop-leave-start { opacity: 1; }
    .xushi-modal-backdrop-leave-end   { opacity: 0; }

    .xushi-modal-panel-enter       { transition: opacity 200ms ease, transform 200ms cubic-bezier(0.32, 0.72, 0, 1); }
    .xushi-modal-panel-enter-start { opacity: 0; transform: translate(-50%, -48%) scale(0.97); }
    .xushi-modal-panel-enter-end   { opacity: 1; transform: translate(-50%, -50%) scale(1); }
    .xushi-modal-panel-leave       { transition: opacity 150ms ease, transform 150ms cubic-bezier(0.32, 0.72, 0, 1); }
    .xushi-modal-panel-leave-start { opacity: 1; transform: translate(-50%, -50%) scale(1); }
    .xushi-modal-panel-leave-end   { opacity: 0; transform: translate(-50%, -48%) scale(0.97); }
</style>
@endonce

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
    @isset($trigger)
        {{ $trigger }}
    @endisset

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            @keydown.window.escape="if (open) hide()"
            style="position:fixed; inset:0; z-index:var(--xushi-z-modal, 1000); pointer-events:none;"
        >
            <div
                x-show="open"
                x-transition:enter="xushi-modal-backdrop-enter"
                x-transition:enter-start="xushi-modal-backdrop-enter-start"
                x-transition:enter-end="xushi-modal-backdrop-enter-end"
                x-transition:leave="xushi-modal-backdrop-leave"
                x-transition:leave-start="xushi-modal-backdrop-leave-start"
                x-transition:leave-end="xushi-modal-backdrop-leave-end"
                class="xushi-modal-backdrop"
                style="pointer-events:all;"
                @if($closeOnOutside) @click="hide()" @endif
            ></div>

            <div
                x-show="open"
                x-transition:enter="xushi-modal-panel-enter"
                x-transition:enter-start="xushi-modal-panel-enter-start"
                x-transition:enter-end="xushi-modal-panel-enter-end"
                x-transition:leave="xushi-modal-panel-leave"
                x-transition:leave-start="xushi-modal-panel-leave-start"
                x-transition:leave-end="xushi-modal-panel-leave-end"
                class="xushi-modal-panel xushi-modal-panel--{{ $size }}"
                style="pointer-events:all; {{ collect(['width' => $width, 'height' => $height, 'max-height' => $height, 'padding' => $padding, 'border-radius' => $radius, 'box-shadow' => $shadow])->filter()->map(fn($v, $k) => "$k:$v")->implode(';') }}"
                @click.stop
            >
                {{ $slot }}
            </div>
        </div>
    </template>
</div>