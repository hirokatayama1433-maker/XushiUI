{{-- progress.blade.php --}}
@props([
    'value'     => 0,
    'color'     => 'accent',
    'size'      => 'md',
    'showvalue' => false,
    'format'    => 'percent',
])

@once
<style>
    .xushi-progress {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
    }

    .xushi-progress-track {
        flex: 1;
        background: color-mix(in oklch, var(--xushi-color-base-neutral) 20%, transparent);
        border-radius: 999px;
        overflow: hidden;
    }

    .xushi-progress-track--sm { height: 4px;  }
    .xushi-progress-track--md { height: 8px;  }
    .xushi-progress-track--lg { height: 12px; }

    .xushi-progress-bar {
        height: 100%;
        border-radius: 999px;
        transition: width 300ms ease;
    }

    .xushi-progress-bar--accent   { background: var(--xushi-color-accent);  }
    .xushi-progress-bar--danger   { background: var(--xushi-color-danger);  }
    .xushi-progress-bar--success  { background: var(--xushi-color-success); }
    .xushi-progress-bar--warning  { background: var(--xushi-color-warning); }
    .xushi-progress-bar--info     { background: var(--xushi-color-info);    }
    .xushi-progress-bar--base     { background: var(--xushi-color-base-content); }

    .xushi-progress-value {
        font-size: var(--xushi-font-size-xs);
        color: var(--xushi-color-base-content);
        opacity: 0.7;
        white-space: nowrap;
        flex-shrink: 0;
    }
</style>
@endonce

@php $width = max(0, min(100, (int) $value)); @endphp

<div {{ $attributes->class(['xushi-progress']) }}>
    <div class="xushi-progress-track xushi-progress-track--{{ $size }}">
        <div
            class="xushi-progress-bar xushi-progress-bar--{{ $color }}"
            style="width: {{ $width }}%"
        ></div>
    </div>

    @if ($showvalue)
        <span class="xushi-progress-value">
            {{ $format === 'percent' ? $width . '%' : $value }}
        </span>
    @endif
</div>