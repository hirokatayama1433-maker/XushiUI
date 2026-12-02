{{-- table-cell.blade.php --}}
@once
<style>
    .xushi-table-cell {
        padding: 0.75rem;
        vertical-align: middle;
        color: var(--xushi-color-base-content);
        white-space: nowrap;
    }
</style>
@endonce

<td {{ $attributes->class(['xushi-table-cell']) }}>
    {{ $slot }}
</td>