{{-- table.blade.php --}}
@props([
    'striped' => false,
])

@once
<style>
    .xushi-table-container {
        width: 100%;
        overflow-x: auto;
        border-radius: var(--xushi-radius-box);
        /* border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent); */
    }

    .xushi-table {
        width: 100%;
        border-collapse: collapse;
        font-size: var(--xushi-font-size-sm);
        color: var(--xushi-color-base-content);
        background: var(--xushi-color-base-foreground-plus);
    }

    /* ── Head ── */
    .xushi-table thead tr {
        border-bottom: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }

    /* ── Body rows ── */
    .xushi-table-tbody tr {
        border-bottom: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        transition: background 100ms ease;
    }

    .xushi-table-tbody tr:last-child {
        border-bottom: none;
    }

    .xushi-table-tbody tr:hover {
        background: color-mix(in oklch, var(--xushi-color-base-content) 4%, transparent);
    }

    /* ── Striped ── */
    .xushi-table--striped .xushi-table-tbody tr:nth-child(even) {
        background: color-mix(in oklch, var(--xushi-color-base-content) 3%, transparent);
    }

    .xushi-table--striped .xushi-table-tbody tr:nth-child(even):hover {
        background: color-mix(in oklch, var(--xushi-color-base-content) 6%, transparent);
    }
</style>
@endonce

<div class="xushi-table-container">
    <table
        {{ $attributes->class([
            'xushi-table',
            'xushi-table--striped' => $striped,
        ]) }}
    >
        @if (!empty($header) && $header->isNotEmpty())
            <thead class="xushi-table-thead">
                <tr>{{ $header }}</tr>
            </thead>
        @endif

        <tbody class="xushi-table-tbody">
            {{ $slot }}
        </tbody>
    </table>
</div>