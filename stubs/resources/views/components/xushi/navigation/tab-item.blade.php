@props([
    'value'    => '',
    'icon'     => null,
    'disabled' => false,
])

<button
    type="button"
    role="tab"
    :class="isActive('{{ $value }}') ? 'xushi-tab-item is-active' : 'xushi-tab-item'"
    :aria-selected="isActive('{{ $value }}')"
    @disabled($disabled)
    @click="setActive('{{ $value }}')"
    {{ $attributes->except(['class']) }}
>
    @if ($icon)
        <xushi:icon :name="$icon" />
    @endif
    {{ $slot }}
</button>