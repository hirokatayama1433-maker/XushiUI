@props([
    'value'   => null,   // numeric position on the scale
    'variant' => 'line', // line | dot
])

<span class="xushi-range-tick {{ $variant === 'dot' ? 'xushi-range-tick--dot' : '' }}">
    <span class="xushi-range-tick-mark"></span>
    @if($slot->isNotEmpty())
        <span class="xushi-range-tick-label">{{ $slot }}</span>
    @endif
</span>