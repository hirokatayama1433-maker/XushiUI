@props([
    'variant'  => 'solid',
    'color'    => 'accent',
    'size'     => 'md',
    'checked'  => false,
    'disabled' => false,
])

@once
<style>
    .xushi-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        user-select: none;
    }
    .xushi-toggle[data-disabled] {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
    .xushi-toggle-track {
        position: relative;
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        flex-shrink: 0;
        transition: background 150ms ease;
    }
    .xushi-toggle-track input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }
    .xushi-toggle-thumb {
        position: absolute;
        border-radius: 50%;
        background: var(--xushi-color-base-content);
        transition: transform 180ms cubic-bezier(0.4, 0, 0.2, 1), background 150ms ease;
        pointer-events: none;
        flex-shrink: 0;
    }
    .xushi-toggle-thumb.is-on {
        background: var(--xushi-color-accent-content);
        transform: translateX(var(--xushi-toggle-travel, 100%));
    }
    .xushi-toggle-label {
        font-size: var(--xushi-font-size-sm);
        color: var(--xushi-color-base-content);
    }
</style>
@endonce

@php
    $colorTokenMap = [
        'accent'    => 'var(--xushi-color-accent)',
        'primary'   => 'var(--xushi-color-accent)',
        'secondary' => 'var(--xushi-color-secondary)',
        'success'   => 'var(--xushi-color-success)',
        'danger'    => 'var(--xushi-color-danger)',
        'warning'   => 'var(--xushi-color-warning)',
        'info'      => 'var(--xushi-color-info)',
    ];

    $sizes = [
        'xs' => ['track-w' => '28px', 'track-h' => '16px', 'thumb' => '12px', 'offset' => '2px'],
        'sm' => ['track-w' => '36px', 'track-h' => '20px', 'thumb' => '14px', 'offset' => '3px'],
        'md' => ['track-w' => '44px', 'track-h' => '24px', 'thumb' => '18px', 'offset' => '3px'],
        'lg' => ['track-w' => '56px', 'track-h' => '30px', 'thumb' => '24px', 'offset' => '3px'],
        'xl' => ['track-w' => '68px', 'track-h' => '36px', 'thumb' => '30px', 'offset' => '3px'],
    ];

    $sz     = $sizes[$size] ?? $sizes['md'];
    $accent = $colorTokenMap[$color] ?? $colorTokenMap['accent'];

    $travelPx = (int) $sz['track-w'] - (int) $sz['thumb'] - 2 * (int) $sz['offset'];

    $trackInactiveBg = $variant === 'soft'
        ? "color-mix(in oklch, {$accent} 25%, transparent)"
        : 'color-mix(in oklch, var(--xushi-color-base-content) 20%, var(--xushi-color-base-foreground))';

    $trackActiveBg = $accent;

    $trackStyle = collect([
        '--xushi-toggle-travel' => $travelPx . 'px',
        'width'                 => $sz['track-w'],
        'height'                => $sz['track-h'],
        'background'            => $checked ? $trackActiveBg : $trackInactiveBg,
    ])->map(fn($v, $k) => "$k: $v")->implode('; ');

    $thumbStyle = collect([
        'width'  => $sz['thumb'],
        'height' => $sz['thumb'],
        'top'    => 'calc(50% - ' . (((int) $sz['thumb']) / 2) . 'px)',
        'left'   => $sz['offset'],
    ])->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

<label
    class="xushi-toggle"
    @if($disabled) data-disabled @endif
    {{ $attributes->except(['name', 'id', 'value', 'checked', 'disabled']) }}
>
    <span
        class="xushi-toggle-track"
        style="{{ $trackStyle }}"
        data-inactive-bg="{{ $trackInactiveBg }}"
        data-active-bg="{{ $trackActiveBg }}"
    >
        <input
            type="checkbox"
            @checked($checked)
            @if($disabled) disabled @endif
            {{ $attributes->only(['name', 'id', 'value']) }}
            onchange="
                const track = this.parentElement;
                const thumb = track.querySelector('.xushi-toggle-thumb');
                const on = this.checked;
                thumb.classList.toggle('is-on', on);
                track.style.background = on ? track.dataset.activeBg : track.dataset.inactiveBg;
            "
        >
        <span
            class="xushi-toggle-thumb {{ $checked ? 'is-on' : '' }}"
            style="{{ $thumbStyle }}"
        ></span>
    </span>

    @if($slot->isNotEmpty())
        <span class="xushi-toggle-label">{{ $slot }}</span>
    @endif
</label>