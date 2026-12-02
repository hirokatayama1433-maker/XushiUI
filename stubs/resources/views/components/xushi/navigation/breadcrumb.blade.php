{{-- breadcrumb.blade.php --}}
@props([
    'separator' => '/',
    'size'      => 'sm',
])

@once
<style>
    .xushi-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.25rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .xushi-breadcrumbs--sm { font-size: var(--xushi-font-size-xs); }
    .xushi-breadcrumbs--md { font-size: var(--xushi-font-size-sm); }

    .xushi-breadcrumb-link {
        color: var(--xushi-color-base-content);
        opacity: 0.6;
        text-decoration: none;
        transition: opacity 150ms ease;
    }

    .xushi-breadcrumb-link:hover { opacity: 1; }

    .xushi-breadcrumb-current {
        color: var(--xushi-color-accent);
        /* font-weight: var(--xushi-font-weight-bold); */
        opacity: 1;
    }

    .xushi-breadcrumb-plain {
        color: var(--xushi-color-base-content);
        opacity: 0.6;
    }

    .xushi-breadcrumb-separator {
        color: var(--xushi-color-base-content);
        opacity: 0.3;
        user-select: none;
        display: flex;
        align-items: center;
    }

    .xushi-breadcrumb-separator::before {
        content: var(--xushi-breadcrumb-sep, '/');
    }
</style>
@endonce

<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol
        class="xushi-breadcrumbs xushi-breadcrumbs--{{ $size }}"
        style="--xushi-breadcrumb-sep: '{{ $separator }}';"
    >
        {{ $slot }}
    </ol>
</nav>