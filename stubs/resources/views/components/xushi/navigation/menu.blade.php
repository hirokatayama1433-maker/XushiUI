{{-- menu.blade.php --}}
@props([
    'label' => null,
])

@once
<style>
    .xushi-menu {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 0.375rem;
    }

    .xushi-menu-label {
        font-size: 0.65rem;
        font-weight: var(--xushi-font-weight-bold);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--xushi-color-base-content);
        opacity: 0.45;
        padding: 0.25rem 0.5rem 0.25rem 0.625rem;
        white-space: nowrap;
    }

    .xushi-menu-divider {
        height: var(--xushi-border-box);
        background: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        margin: 0.25rem 0;
    }
</style>
@endonce

<div {{ $attributes->class(['xushi-menu']) }}>
    @if ($label)
        <div class="xushi-menu-label">{{ $label }}</div>
    @endif

    {{ $slot }}
</div>