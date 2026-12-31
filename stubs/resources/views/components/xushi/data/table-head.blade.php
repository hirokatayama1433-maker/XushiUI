{{-- table-head.blade.php --}}
@props([
    'sort' => null,
])

@once
<style>
    .xushi-table-head {
        font-size: var(--xushi-font-size-xs);
        font-weight: var(--xushi-font-weight-bold);
        color: var(--xushi-color-base-content);
        opacity: 0.6;
        text-align: left;
        padding: 0.625rem 0.75rem;
        white-space: nowrap;
        user-select: none;
    }

    .xushi-table-head--sortable {
        cursor: pointer;
    }

    .xushi-table-head--sortable:hover {
        opacity: 1;
        color: var(--xushi-color-accent);
    }

    .xushi-table-head-inner {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .xushi-table-sort-icon {
        width: 0.875rem;
        height: 0.875rem;
        opacity: 0.4;
        transition: opacity 150ms ease, transform 150ms ease;
    }

    .xushi-table-sort-icon--asc  { opacity: 1; transform: rotate(0deg);   }
    .xushi-table-sort-icon--desc { opacity: 1; transform: rotate(180deg); }
</style>
@endonce

<th
    {{ $attributes->class([
        'xushi-table-head',
        'xushi-table-head--sortable' => $sort,
    ]) }}
    @if ($sort) x-data="xushiTableSort()" @click="toggle('{{ $attributes->get('name', '') }}')" @endif
>
    <span class="xushi-table-head-inner">
        {{ $slot }}

        @if ($sort)
            <svg
                viewBox="0 0 20 20"
                fill="currentColor"
                class="xushi-table-sort-icon xushi-table-sort-icon--{{ $sort }}"
            >
                <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
            </svg>
        @endif
    </span>
</th>