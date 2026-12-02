{{-- accordion.blade.php --}}
@props([
    'multiple' => false,
    'default'  => null,
    'variant'  => 'default',
    'radius'   => null,
    'margin'   => null,
])

@once
<style>
    .xushi-accordion {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .xushi-accordion--default {
        /* border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); */
        overflow: hidden;
    }
    .xushi-accordion--separated {
        gap: 0.5rem;
    }
    .xushi-accordion--separated > .xushi-accordion-item {
        /* border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); */
        border-radius: var(--xushi-radius-box);
        overflow: hidden;
    }
    .xushi-accordion-trigger:focus-visible {
        outline: 2px solid var(--xushi-color-accent);
        outline-offset: -2px;
    }
    .xushi-accordion-panel {
        display: grid;
        grid-template-rows: 0fr;
        opacity: 0;
        transition: grid-template-rows 200ms ease, opacity 200ms ease;
    }
    .xushi-accordion-panel > * {
        overflow: hidden;
    }
    .xushi-accordion-panel.is-open {
        grid-template-rows: 1fr;
        opacity: 1;
    }
</style>
@endonce

@once
<script>
    document.addEventListener('alpine:init', () => {
        try {
            Alpine.data('xushiAccordion', ({ multiple = false, default: defaultOpen = '' } = {}) => ({
                openItems: defaultOpen ? [defaultOpen] : [],
                toggle(value) {
                    if (this.isOpen(value)) {
                        this.openItems = this.openItems.filter(v => v !== value);
                    } else {
                        this.openItems = multiple ? [...this.openItems, value] : [value];
                    }
                },
                isOpen(value) {
                    return this.openItems.includes(value);
                },
            }));
        } catch (e) {
            console.error('[Xushi] xushiAccordion failed to register', e);
        }
    });
</script>
@endonce

@php
    $style = collect([
        'border-radius' => $radius ?? 'var(--xushi-radius-box)',
        'margin'        => $margin,
        'background'    => 'var(--xushi-color-base-foreground)',
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<div
    x-data="xushiAccordion({ multiple: {{ $multiple ? 'true' : 'false' }}, default: '{{ $default ?? '' }}' })"
    class="xushi-accordion xushi-accordion--{{ $variant }}"
    style="{{ $style }}"
    {{ $attributes }}
>
    {{ $slot }}
</div>