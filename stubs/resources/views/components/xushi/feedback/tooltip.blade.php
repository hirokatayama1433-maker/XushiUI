{{-- tooltip.blade.php --}}
@props([
    'text' => null,
])

@once
<style>
    .xushi-tooltip-root {
        position: relative;
        display: inline-flex;
    }

    .xushi-tooltip-panel {
        position: fixed;
        z-index: var(--xushi-z-tooltip);
        background: var(--xushi-color-base-foreground-plus);
        color: var(--xushi-color-base-content);
        font-size: var(--xushi-font-size-xs);
        line-height: 1.4;
        padding: 0.375rem 0.625rem;
        border-radius: var(--xushi-radius-box);
        white-space: normal;
        max-width: 220px;
        pointer-events: none;
        box-shadow: var(--xushi-effect-shadow);
    }

    .xushi-tooltip-enter {
        transition: opacity 150ms ease, transform 150ms ease;
    }
    .xushi-tooltip-enter-start {
        opacity: 0;
        transform: translateY(2px) scale(0.98);
    }
    .xushi-tooltip-enter-end {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .xushi-tooltip-leave {
        transition: opacity 100ms ease;
    }
    .xushi-tooltip-leave-start { opacity: 1; }
    .xushi-tooltip-leave-end   { opacity: 0; }
</style>
@endonce

<div
    x-data="{
        open: false,
        show(trigger, panel) {
            this.open = true;
            this.$nextTick(() => xushiPosition(trigger, panel));
        },
        hide() { this.open = false; },
    }"
    class="xushi-tooltip-root"
    @mouseenter="show($refs.trigger, $refs.panel)"
    @mouseleave="hide()"
    @keydown.escape.window="hide()"
    {{ $attributes }}
>
    <div x-ref="trigger">{{ $trigger ?? $slot }}</div>

    <template x-teleport="body">
        <div
            x-ref="panel"
            x-show="open"
            x-cloak
            x-transition:enter="xushi-tooltip-enter"
            x-transition:enter-start="xushi-tooltip-enter-start"
            x-transition:enter-end="xushi-tooltip-enter-end"
            x-transition:leave="xushi-tooltip-leave"
            x-transition:leave-start="xushi-tooltip-leave-start"
            x-transition:leave-end="xushi-tooltip-leave-end"
            class="xushi-tooltip-panel"
        >
            {{ $slot->isNotEmpty() && isset($trigger) ? $slot : $text }}
        </div>
    </template>
</div>