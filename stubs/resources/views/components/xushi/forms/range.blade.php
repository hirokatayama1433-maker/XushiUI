@props([
    'color'            => 'accent',
    'variant'          => 'default',  // default | thin | thick
    'min'              => 0,
    'max'              => 100,
    'step'             => 1,
    'bigStep'          => null,       // shift+arrow multiplier
    'value'            => null,       // single: "50" | range: "20,80"
    'range'            => false,      // two-thumb mode
    'minStepsBetween'  => 1,          // range only
    'tickPosition'     => 'below',    // below | inside
    'disabled'         => false,
    'radius'           => null,
    'shadow'           => null,
    'margin'           => null,
    'showValue'    => false,
    'valuePrefix'  => '',
    'valueSuffix'  => '',
])

@once
<style>
    /* ── Wrapper ── */
    .xushi-range-wrap {
        display: flex;
        flex-direction: column;
        gap: 0;
        width: 100%;
        position: relative;
    }

    .xushi-range-wrap--disabled {
        opacity: 0.5;
        pointer-events: none;
    }

    /* ── Track container (holds the actual input(s)) ── */
    .xushi-range-track-area {
        position: relative;
        display: flex;
        align-items: center;
        height: var(--xushi-size-selector);
    }

    /* ── Native input reset ── */
    .xushi-range-input {
        -webkit-appearance: none;
        appearance: none;
        position: absolute;
        left: 0;
        width: 100%;
        height: 100%;
        background: transparent;
        cursor: pointer;
        margin: 0;
        padding: 0;
        outline: none;
        pointer-events: none; /* thumbs only get pointer events */
    }

    .xushi-range-input::-webkit-slider-thumb  { pointer-events: all; }
    .xushi-range-input::-moz-range-thumb      { pointer-events: all; }

    /* ── Track pseudo SVG via box-shadow on a ::before ── */
    .xushi-range-track-area::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        height: var(--xushi-range-track-h);
        border-radius: var(--xushi-range-track-radius);
        background: var(--xushi-range-track);
        pointer-events: none;
    }

    /* ── Fill bar (absolutely positioned div, driven by JS vars) ── */
    .xushi-range-fill-bar {
        position: absolute;
        height: var(--xushi-range-track-h);
        border-radius: var(--xushi-range-track-radius);
        background: var(--xushi-range-fill);
        pointer-events: none;
        left: var(--xushi-range-fill-left, 0%);
        width: var(--xushi-range-fill-width, 50%);
        transition: left 0ms, width 0ms;
    }

    /* ── Webkit track (transparent, real track is ::before) ── */
    .xushi-range-input::-webkit-slider-runnable-track {
        height: var(--xushi-range-track-h);
        background: transparent;
    }

    .xushi-range-input::-moz-range-track {
        height: var(--xushi-range-track-h);
        background: transparent;
    }

    /* Firefox — hide native progress, we draw our own */
    .xushi-range-input::-moz-range-progress {
        background: transparent;
        height: var(--xushi-range-track-h);
    }

    /* ── Thumb ── */
    .xushi-range-input::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: var(--xushi-range-thumb-size);
        height: var(--xushi-range-thumb-size);
        border-radius: 50%;
        background: var(--xushi-range-thumb-bg);
        border: var(--xushi-range-thumb-border-w) solid var(--xushi-range-thumb-border-color);
        box-shadow: var(--xushi-range-thumb-shadow);
        margin-top: calc((var(--xushi-range-track-h) - var(--xushi-range-thumb-size)) / 2);
        cursor: grab;
        transition: transform 120ms ease, box-shadow 120ms ease;
        position: relative;
        z-index: 2;
    }

    .xushi-range-input::-moz-range-thumb {
        width: var(--xushi-range-thumb-size);
        height: var(--xushi-range-thumb-size);
        border-radius: 50%;
        background: var(--xushi-range-thumb-bg);
        border: var(--xushi-range-thumb-border-w) solid var(--xushi-range-thumb-border-color);
        box-shadow: var(--xushi-range-thumb-shadow);
        cursor: grab;
        transition: transform 120ms ease, box-shadow 120ms ease;
    }

    .xushi-range-input:active::-webkit-slider-thumb { cursor: grabbing; }
    .xushi-range-input:active::-moz-range-thumb     { cursor: grabbing; }

    .xushi-range-input:not(:disabled):hover::-webkit-slider-thumb,
    .xushi-range-input:not(:disabled):focus::-webkit-slider-thumb {
        transform: scale(1.15);
        box-shadow: 0 0 0 4px var(--xushi-range-thumb-ring);
    }

    .xushi-range-input:not(:disabled):hover::-moz-range-thumb,
    .xushi-range-input:not(:disabled):focus::-moz-range-thumb {
        transform: scale(1.15);
        box-shadow: 0 0 0 4px var(--xushi-range-thumb-ring);
    }

    /* ── Ticks row ── */
    .xushi-range-ticks {
        display: flex;
        justify-content: space-between;
        padding: 0 calc(var(--xushi-range-thumb-size) / 2);
        margin-top: 4px;
        pointer-events: none;
    }

    .xushi-range-ticks--inside {
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        padding: 0 calc(var(--xushi-range-thumb-size) / 2);
        margin-top: 0;
        display: flex;
        justify-content: space-between;
        z-index: 1;
    }

    /* ── Individual tick ── */
    .xushi-range-tick {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        font-size: var(--xushi-font-size-xs);
        color: var(--xushi-color-base-content);
        opacity: 0.5;
        min-width: 0;
    }

    .xushi-range-tick-mark {
        width: 1.5px;
        height: 6px;
        background: currentColor;
        border-radius: 1px;
    }

    /* dot variant — inside track */
    .xushi-range-tick--dot .xushi-range-tick-mark {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--xushi-range-track);
    }

    /* when inside the fill area the dot flips to fill-contrast */
    .xushi-range-tick--dot-active .xushi-range-tick-mark {
        background: var(--xushi-range-fill-dot);
    }
</style>
@endonce

@php
    $borderBase = 'color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent)';

    $colorMap = [
        'base' => [
            'fill'         => 'var(--xushi-color-base-contrast)',
            'fill-dot'     => 'var(--xushi-color-base-contrast-content)',
            'track'        => 'var(--xushi-color-base-foreground-plus)',
            'thumb-bg'     => 'var(--xushi-color-base-contrast)',
            'thumb-border' => 'var(--xushi-color-base-foreground)',
            'thumb-ring'   => 'color-mix(in oklch, var(--xushi-color-base-contrast) 20%, transparent)',
        ],
        'accent' => [
            'fill'         => 'var(--xushi-color-accent)',
            'fill-dot'     => 'var(--xushi-color-accent-content)',
            'track'        => 'color-mix(in oklch, var(--xushi-color-accent) 20%, var(--xushi-color-base-foreground-plus))',
            'thumb-bg'     => 'var(--xushi-color-accent)',
            'thumb-border' => 'var(--xushi-color-base-foreground)',
            'thumb-ring'   => 'color-mix(in oklch, var(--xushi-color-accent) 25%, transparent)',
        ],
        'success' => [
            'fill'         => 'var(--xushi-color-success)',
            'fill-dot'     => 'var(--xushi-color-success-content)',
            'track'        => 'color-mix(in oklch, var(--xushi-color-success) 20%, var(--xushi-color-base-foreground-plus))',
            'thumb-bg'     => 'var(--xushi-color-success)',
            'thumb-border' => 'var(--xushi-color-base-foreground)',
            'thumb-ring'   => 'color-mix(in oklch, var(--xushi-color-success) 25%, transparent)',
        ],
        'danger' => [
            'fill'         => 'var(--xushi-color-danger)',
            'fill-dot'     => 'var(--xushi-color-danger-content)',
            'track'        => 'color-mix(in oklch, var(--xushi-color-danger) 20%, var(--xushi-color-base-foreground-plus))',
            'thumb-bg'     => 'var(--xushi-color-danger)',
            'thumb-border' => 'var(--xushi-color-base-foreground)',
            'thumb-ring'   => 'color-mix(in oklch, var(--xushi-color-danger) 25%, transparent)',
        ],
        'warning' => [
            'fill'         => 'var(--xushi-color-warning)',
            'fill-dot'     => 'var(--xushi-color-warning-content)',
            'track'        => 'color-mix(in oklch, var(--xushi-color-warning) 20%, var(--xushi-color-base-foreground-plus))',
            'thumb-bg'     => 'var(--xushi-color-warning)',
            'thumb-border' => 'var(--xushi-color-base-foreground)',
            'thumb-ring'   => 'color-mix(in oklch, var(--xushi-color-warning) 25%, transparent)',
        ],
        'info' => [
            'fill'         => 'var(--xushi-color-info)',
            'fill-dot'     => 'var(--xushi-color-info-content)',
            'track'        => 'color-mix(in oklch, var(--xushi-color-info) 20%, var(--xushi-color-base-foreground-plus))',
            'thumb-bg'     => 'var(--xushi-color-info)',
            'thumb-border' => 'var(--xushi-color-base-foreground)',
            'thumb-ring'   => 'color-mix(in oklch, var(--xushi-color-info) 25%, transparent)',
        ],
    ];

    $t = $colorMap[$color] ?? $colorMap['accent'];

    $trackH = match($variant) {
        'thin'  => '3px',
        'thick' => '10px',
        default => '6px',
    };

    $thumbSize = match($variant) {
        'thin'  => 'calc(var(--xushi-size-selector) * 0.65)',
        'thick' => 'calc(var(--xushi-size-selector) * 0.9)',
        default => 'calc(var(--xushi-size-selector) * 0.75)',
    };

    // Parse value
    $isRange = $range;
    if ($isRange) {
        $parts  = array_map('trim', explode(',', $value ?? ''));
        $valLow  = isset($parts[0]) && $parts[0] !== '' ? (float)$parts[0] : (float)$min;
        $valHigh = isset($parts[1]) && $parts[1] !== '' ? (float)$parts[1] : (float)$max;
    } else {
        $valSingle = $value !== null ? (float)$value : (float)$min;
        $pct       = ($max - $min) > 0
            ? round((($valSingle - $min) / ($max - $min)) * 100, 4)
            : 0;
    }

    $hasTicks    = $slot->isNotEmpty();
    $ticksInside = $tickPosition === 'inside';

    $wrapStyle = collect([
        '--xushi-range-fill'               => $t['fill'],
        '--xushi-range-fill-dot'           => $t['fill-dot'],
        '--xushi-range-track'              => $t['track'],
        '--xushi-range-thumb-bg'           => $t['thumb-bg'],
        '--xushi-range-thumb-border-color' => $t['thumb-border'],
        '--xushi-range-thumb-border-w'     => '2px',
        '--xushi-range-thumb-shadow'       => $shadow ?? 'var(--xushi-effect-shadow)',
        '--xushi-range-thumb-ring'         => $t['thumb-ring'],
        '--xushi-range-thumb-size'         => $thumbSize,
        '--xushi-range-track-h'            => $trackH,
        '--xushi-range-track-radius'       => $radius ?? '999px',
        'margin'                           => $margin,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');

    $wrapId = 'xr-' . substr(md5(uniqid()), 0, 8);

    $wrapClasses = collect([
        'xushi-range-wrap',
        $disabled ? 'xushi-range-wrap--disabled' : '',
    ])->filter()->implode(' ');
@endphp

<div
    id="{{ $wrapId }}"
    class="{{ $wrapClasses }}"
    style="{{ $wrapStyle }}"
    data-min="{{ $min }}"
    data-max="{{ $max }}"
    data-range="{{ $isRange ? 'true' : 'false' }}"
>
    {{-- Slider row: track + optional value readout --}}
    <div style="display:flex; align-items:center; gap:0.75rem;">

        <div class="xushi-range-track-area" style="flex:1;">

            {{-- Fill bar --}}
            <div class="xushi-range-fill-bar"></div>

            {{-- Ticks inside track --}}
            @if($hasTicks && $ticksInside)
                <div class="xushi-range-ticks xushi-range-ticks--inside">
                    {{ $slot }}
                </div>
            @endif

            @if($isRange)
                <input
                    class="xushi-range-input xushi-range-input--low"
                    type="range"
                    min="{{ $min }}" max="{{ $max }}" step="{{ $step }}"
                    value="{{ $valLow }}"
                    @if($bigStep) data-big-step="{{ $bigStep }}" @endif
                    @disabled($disabled)
                    {{ $attributes->only(['name', 'wire:model', 'wire:model.live', 'id']) }}
                >
                <input
                    class="xushi-range-input xushi-range-input--high"
                    type="range"
                    min="{{ $min }}" max="{{ $max }}" step="{{ $step }}"
                    value="{{ $valHigh }}"
                    @if($bigStep) data-big-step="{{ $bigStep }}" @endif
                    @disabled($disabled)
                >
            @else
                <input
                    class="xushi-range-input"
                    type="range"
                    min="{{ $min }}" max="{{ $max }}" step="{{ $step }}"
                    value="{{ $valSingle }}"
                    @if($bigStep) data-big-step="{{ $bigStep }}" @endif
                    @disabled($disabled)
                    {{ $attributes->only(['name', 'wire:model', 'wire:model.live', 'id']) }}
                >
            @endif
        </div>

        {{-- Value readout --}}
        @if($showValue)
            <span
                class="xushi-range-value"
                data-prefix="{{ $valuePrefix }}"
                data-suffix="{{ $valueSuffix }}"
                style="
                    font-size: var(--xushi-font-size-sm);
                    font-weight: var(--xushi-font-weight-med);
                    color: var(--xushi-color-base-content);
                    font-variant-numeric: tabular-nums;
                    min-width: 3ch;
                    text-align: right;
                    white-space: nowrap;
                    flex-shrink: 0;
                "
            ></span>
        @endif

    </div>

    {{-- Ticks below --}}
    @if($hasTicks && !$ticksInside)
        <div class="xushi-range-ticks">
            {{ $slot }}
        </div>
    @endif
</div>

<script>
    (function () {
    const wrap = document.getElementById('{{ $wrapId }}');
    if (!wrap) return;

    const isRange = wrap.dataset.range === 'true';
    const min     = parseFloat(wrap.dataset.min);
    const max     = parseFloat(wrap.dataset.max);
    const fill    = wrap.querySelector('.xushi-range-fill-bar');
    const readout = wrap.querySelector('.xushi-range-value');

    function pct(val) {
        return ((val - min) / (max - min)) * 100;
    }

    function updateFill() {
        if (isRange) {
            const low  = wrap.querySelector('.xushi-range-input--low');
            const high = wrap.querySelector('.xushi-range-input--high');
            if (!low || !high) return;
            const lo = pct(parseFloat(low.value));
            const hi = pct(parseFloat(high.value));
            fill.style.setProperty('--xushi-range-fill-left',  lo + '%');
            fill.style.setProperty('--xushi-range-fill-width', (hi - lo) + '%');
            if (readout) {
                const pre = readout.dataset.prefix ?? '';
                const suf = readout.dataset.suffix ?? '';
                readout.textContent = pre + low.value + ' – ' + high.value + suf;
            }
        } else {
            const inp = wrap.querySelector('.xushi-range-input');
            if (!inp) return;
            const p = pct(parseFloat(inp.value));
            fill.style.setProperty('--xushi-range-fill-left',  '0%');
            fill.style.setProperty('--xushi-range-fill-width', p + '%');
            if (readout) {
                const pre = readout.dataset.prefix ?? '';
                const suf = readout.dataset.suffix ?? '';
                readout.textContent = pre + inp.value + suf;
            }
        }
    }

    wrap.querySelectorAll('.xushi-range-input').forEach(inp => {
        const bigStep = parseFloat(inp.dataset.bigStep ?? 0);
        if (bigStep) {
            inp.addEventListener('keydown', e => {
                if (!e.shiftKey) return;
                if (e.key === 'ArrowRight' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    inp.value = Math.min(max, parseFloat(inp.value) + bigStep);
                    inp.dispatchEvent(new Event('input', { bubbles: true }));
                }
                if (e.key === 'ArrowLeft' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    inp.value = Math.max(min, parseFloat(inp.value) - bigStep);
                    inp.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        }

        @if($isRange)
        const minGap = {{ $minStepsBetween }} * {{ $step }};
        inp.addEventListener('input', () => {
            const low  = wrap.querySelector('.xushi-range-input--low');
            const high = wrap.querySelector('.xushi-range-input--high');
            if (inp.classList.contains('xushi-range-input--low')) {
                if (parseFloat(low.value) > parseFloat(high.value) - minGap)
                    low.value = parseFloat(high.value) - minGap;
            } else {
                if (parseFloat(high.value) < parseFloat(low.value) + minGap)
                    high.value = parseFloat(low.value) + minGap;
            }
            updateFill();
        });
        @else
        inp.addEventListener('input', updateFill);
        @endif
    });

    updateFill();
    })();
</script>