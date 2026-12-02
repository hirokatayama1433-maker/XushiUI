@props([
    'value' => '',
])

<div
    x-show="isActive('{{ $value }}')"
    x-cloak
    role="tabpanel"
    {{ $attributes->class(['xushi-tab-panel']) }}
>{{ $slot }}</div>