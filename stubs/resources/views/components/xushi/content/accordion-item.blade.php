{{-- accordion-item.blade.php --}}
@props([
    'value'    => '',
    'open'     => false,
    'disabled' => false,
])

@once
<style>
    .xushi-accordion-item {
            /* border-top: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); */
    }
    .xushi-accordion-item:first-child {
        border-top: none;
    }
    .xushi-accordion-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 1rem 1.25rem;
        background: transparent;
        border: none;
        cursor: pointer;
        font-family: var(--xushi-font-family);
        font-size: var(--xushi-font-size-base);
        font-weight: var(--xushi-font-weight-bold);
        color: var(--xushi-color-base-content);
        text-align: left;
        gap: 1rem;
        box-sizing: border-box;
        transition: background 150ms ease;
    }
    .xushi-accordion-trigger:hover {
        background: color-mix(in oklch, var(--xushi-color-base-neutral) 50%, transparent);
    }
    .xushi-accordion-trigger-icon {
        width: 0.875rem;
        height: 0.875rem;
        flex-shrink: 0;
        opacity: 0.5;
        transition: transform 200ms cubic-bezier(0.4, 0, 0.2, 1);
    }
    .xushi-accordion-trigger-icon.is-open {
        transform: rotate(180deg);
    }
    .xushi-accordion-panel-inner {
        padding: 1rem 1.25rem;
        font-size: var(--xushi-font-size-base);
        line-height: 1.6;
        color: var(--xushi-color-base-content);
        background: var(--xushi-color-base-background);
    }
    .xushi-accordion-item--disabled {
        opacity: 0.5;
        pointer-events: none;
    }
</style>
@endonce

<div
    class="xushi-accordion-item{{ $disabled ? ' xushi-accordion-item--disabled' : '' }}"
>
    <button
        type="button"
        class="xushi-accordion-trigger"
        @click="toggle('{{ $value }}')"
        :aria-expanded="isOpen('{{ $value }}')"
        @if($disabled) disabled @endif
    >
        <span style="flex:1; min-width:0;">
            @isset($heading){{ $heading }}@endisset
        </span>

        <svg
            class="xushi-accordion-trigger-icon"
            :class="{ 'is-open': isOpen('{{ $value }}') }"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>

    <div
        class="xushi-accordion-panel{{ $open ? ' is-open' : '' }}"
        :class="{ 'is-open': isOpen('{{ $value }}') }"
    >
        <div>
            <div class="xushi-accordion-panel-inner">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>