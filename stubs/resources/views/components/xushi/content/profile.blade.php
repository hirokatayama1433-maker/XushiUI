{{-- profile.blade.php --}}
@props([
    'name'       => '',
    'role'       => null,
    'email'      => null,
    'src'        => null,
    'alt'        => '',
    'href'       => null,
    'layout'     => 'horizontal',
    'size' => 'md',
])

@once
<style>
    .xushi-profile {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        text-decoration: none;
        color: inherit;
        min-width: 0;
    }

    .xushi-profile--vertical {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .xushi-profile--compact { gap: 0.5rem; }

    /* ── Avatar ── */
    .xushi-profile-avatar {
        position: relative;
        flex-shrink: 0;
        border-radius: 999px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: var(--xushi-font-weight-bold);
        background: var(--xushi-color-accent);
        color: var(--xushi-color-accent-content);
    }

    .xushi-profile-avatar--sm { width: 2rem;   height: 2rem;   font-size: 0.75rem;  }
    .xushi-profile-avatar--md { width: 2.5rem; height: 2.5rem; font-size: 0.9rem;   }
    .xushi-profile-avatar--lg { width: 3rem;   height: 3rem;   font-size: 1.1rem;   }
    .xushi-profile-avatar--xl { width: 4rem;   height: 4rem;   font-size: 1.5rem;   }

    .xushi-profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ── Info ── */
    .xushi-profile-info {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
        min-width: 0;
    }

    .xushi-profile--vertical .xushi-profile-info {
        align-items: center;
    }

    .xushi-profile--compact .xushi-profile-info { gap: 0; }

    .xushi-profile-name {
        font-weight: var(--xushi-font-weight-bold);
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: var(--xushi-color-base-content);
    }

    .xushi-profile--compact .xushi-profile-name { font-size: var(--xushi-font-size-sm); }

    .xushi-profile-role,
    .xushi-profile-email {
        font-size: var(--xushi-font-size-xs);
        line-height: 1.3;
        color: var(--xushi-color-base-content);
        opacity: 0.6;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .xushi-profile-role { font-size: 0.8125rem; }

    /* ── Trailing ── */
    .xushi-profile-trailing {
        margin-left: auto;
        flex-shrink: 0;
    }

    .xushi-profile--vertical .xushi-profile-trailing {
        margin-left: 0;
    }
</style>
@endonce

@php
    $tag      = $href ? 'a' : 'div';
    $initials = collect(explode(' ', trim($name)))
                    ->map(fn($w) => strtoupper($w[0] ?? ''))
                    ->take(2)
                    ->join('');
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class([
        'xushi-profile',
        "xushi-profile--{$layout}",
    ]) }}
>
    {{-- Avatar --}}
    <div class="xushi-profile-avatar xushi-profile-avatar--{{ $size }}">
        @if ($src)
            <img src="{{ $src }}" alt="{{ $alt ?: $name }}" />
        @else
            {{ $initials }}
        @endif
    </div>

    {{-- Info --}}
    <div class="xushi-profile-info">
        <span class="xushi-profile-name">{{ $name }}</span>

        @if ($role)
            <span class="xushi-profile-role">{{ $role }}</span>
        @endif

        @if ($email && $layout !== 'compact')
            <span class="xushi-profile-email">{{ $email }}</span>
        @endif

        @if (!empty($meta) && $meta->isNotEmpty())
            <div style="margin-top:0.25rem;">{{ $meta }}</div>
        @endif
    </div>

    @if (!empty($trailing) && $trailing->isNotEmpty())
        <div class="xushi-profile-trailing">{{ $trailing }}</div>
    @endif

</{{ $tag }}>