{{-- breadcrumb-item.blade.php --}}
@props([
    'href'    => null,
    'current' => false,
])

<li style="display:contents;">
    @if ($current)
        <span class="xushi-breadcrumb-current" aria-current="page">{{ $slot }}</span>

    @elseif ($href)
        <a href="{{ $href }}" class="xushi-breadcrumb-link">{{ $slot }}</a>
        <span class="xushi-breadcrumb-separator" aria-hidden="true"></span>

    @else
        <span class="xushi-breadcrumb-plain">{{ $slot }}</span>
        <span class="xushi-breadcrumb-separator" aria-hidden="true"></span>
    @endif
</li>