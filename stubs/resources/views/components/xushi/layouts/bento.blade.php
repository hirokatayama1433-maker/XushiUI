@props([
    'cols'    => 4,
    'gap'     => 'var(--xushi-gap-md, 1.25rem)',
    'height'  => 'auto',
    'margin'  => null,
    'devmode' => false,
    'gridId'  => null,
])

@once('xushi-bento-styles')
<style>
    .xushi-bento {
        display: grid;
        width: 100%;
    }

    /* devmode */
    .xushi-bento--dev .xushi-bento-panel {
        outline: 2px dashed rgba(99,102,241,0.45);
        position: relative;
    }
    .xushi-bento--dev .xushi-bento-panel::before {
        content: attr(data-pg-area);
        position: absolute; top: 4px; right: 6px;
        font-size: 10px; font-family: monospace;
        color: rgba(99,102,241,0.8);
        background: rgba(99,102,241,0.08);
        padding: 1px 6px; border-radius: 3px;
        pointer-events: none;
        z-index: 10;
    }
    .xushi-bento--dev-bar {
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 12px; flex-wrap: wrap;
    }
    .xushi-bento--dev-btn {
        font-size: 12px; padding: 4px 12px;
        border: 1px solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        border-radius: var(--xushi-radius-field);
        background: var(--xushi-color-base-foreground);
        cursor: pointer;
        color: var(--xushi-color-base-content);
        font-family: inherit;
    }
    .xushi-bento--dev-btn:hover { background: var(--xushi-color-base-foreground-plus); }
    .xushi-bento--dev-btn.active { background: var(--xushi-color-base-contrast); color: var(--xushi-color-base-contrast-content); border-color: var(--xushi-color-base-contrast); }
    .xushi-bento--dev-output {
        display: none;
        background: var(--xushi-color-base-background);
        color: oklch(75% 0.199 145);
        font-family: monospace; font-size: 12px;
        padding: 1rem;
        border-radius: var(--xushi-radius-box);
        margin-bottom: 1rem;
        white-space: pre;
        overflow-x: auto;
        max-height: 300px; overflow-y: auto;
        border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
    .xushi-bento--dev-output.visible { display: block; }
    .xushi-bento--dev-note {
        font-size: 11px;
        color: var(--xushi-color-base-content);
        opacity: 0.4;
        margin-left: auto;
    }
</style>
@endonce

@once('xushi-bento-script')
<script>
(function XushiBentoResolver() {

    const BREAKPOINTS = [
        { maxWidth: 900, cols: 2 },
        { maxWidth: 600, cols: 1 },
    ];

    function getSpan(el, gridCols) {
        const colAttr = el.getAttribute('data-colspan') || '1';
        const colspan = colAttr === 'full'
            ? gridCols
            : Math.min(parseInt(colAttr) || 1, gridCols);
        const rowspan = Math.max(parseInt(el.getAttribute('data-rowspan')) || 1, 1);
        return { colspan, rowspan };
    }

    function placeItems(panels, gridCols) {
        const grid       = [];
        const panelAreas = new Map();

        function ensureRows(count) {
            while (grid.length < count) grid.push(new Array(gridCols).fill(null));
        }

        function canPlace(row, col, colspan, rowspan) {
            for (let r = row; r < row + rowspan; r++)
                for (let c = col; c < col + colspan; c++) {
                    if (c >= gridCols) return false;
                    if (grid[r]?.[c] != null) return false;
                }
            return true;
        }

        function place(row, col, colspan, rowspan, name) {
            for (let r = row; r < row + rowspan; r++) {
                ensureRows(r + 1);
                for (let c = col; c < col + colspan; c++) grid[r][c] = name;
            }
        }

        panels.forEach((el, i) => {
            const name = `xb-area-${i}`;
            const { colspan, rowspan } = getSpan(el, gridCols);
            let placed = false;

            outer: for (let r = 0; r < grid.length + rowspan; r++) {
                ensureRows(r + 1);
                for (let c = 0; c <= gridCols - colspan; c++) {
                    if (canPlace(r, c, colspan, rowspan)) {
                        place(r, c, colspan, rowspan, name);
                        panelAreas.set(el, name);
                        placed = true;
                        break outer;
                    }
                }
            }

            if (!placed) {
                ensureRows(grid.length + 1);
                place(grid.length - 1, 0, 1, 1, name);
                panelAreas.set(el, name);
            }
        });

        return { grid, panelAreas };
    }

    function buildCss(gridId, grid, cols, panelAreas, panels, mediaMax) {
        const areas = grid.map(row => `"${row.map(c => c ?? '.').join(' ')}"`).join('\n    ');

        let css = `.${gridId} {\n` +
                  `  grid-template-columns: repeat(${cols}, 1fr);\n` +
                  `  grid-template-areas:\n    ${areas};\n` +
                  `}\n`;

        panels.forEach((el, i) => {
            const area = panelAreas.get(el);
            if (area) css += `.${gridId} [data-pg-index="${i}"] { grid-area: ${area}; }\n`;
        });

        if (mediaMax != null) {
            return `@media (max-width: ${mediaMax}px) {\n` +
                css.split('\n').map(l => l ? '  ' + l : '').join('\n') +
                `\n}`;
        }
        return css;
    }

    const debugData = new Map();

    function resolveGrid(container) {
        const cols   = parseInt(container.getAttribute('data-cols')) || 4;
        const gridId = container.getAttribute('data-grid-id');

        const panels = Array.from(container.children).filter(el => el.classList.contains('xushi-bento-panel'));
        panels.forEach((el, i) => el.setAttribute('data-pg-index', i));

        const desktop = placeItems(panels, cols);
        panels.forEach(el => el.setAttribute('data-pg-area', desktop.panelAreas.get(el) ?? ''));

        const bpResults = BREAKPOINTS.map(bp => {
            const { grid, panelAreas } = placeItems(panels, bp.cols);
            return { ...bp, grid, panelAreas };
        });

        debugData.set(gridId, { cols, panels: panels.length, desktop, breakpoints: bpResults });

        return [
            buildCss(gridId, desktop.grid, cols, desktop.panelAreas, panels),
            ...bpResults.map(bp => buildCss(gridId, bp.grid, bp.cols, bp.panelAreas, panels, bp.maxWidth)),
        ].join('\n\n');
    }

    function run() {
        let css = '';
        document.querySelectorAll('[data-xushi-bento]').forEach(c => css += resolveGrid(c) + '\n');
        let el = document.getElementById('xushi-bento-styles');
        if (!el) {
            el = document.createElement('style');
            el.id = 'xushi-bento-styles';
            document.head.appendChild(el);
        }
        el.textContent = css;

        document.querySelectorAll('.xushi-bento--dev-output.visible').forEach(out => {
            const gridId = out.dataset.for;
            if (gridId) out.textContent = buildDebugText(gridId);
        });
    }

    function buildDebugText(gridId) {
        const d = debugData.get(gridId);
        if (!d) return '';
        const lines = [];
        lines.push(`Grid: ${gridId} | cols: ${d.cols} | panels: ${d.panels} | rows: ${d.desktop.grid.length}`);
        lines.push('Template areas (desktop):');
        d.desktop.grid.forEach(row => lines.push('  ' + row.map(c => (c ?? '.').padEnd(16)).join('')));
        d.breakpoints.forEach(bp => {
            lines.push(`Template areas (≤${bp.maxWidth}px, ${bp.cols}-col):`);
            bp.grid.forEach(row => lines.push('  ' + row.map(c => (c ?? '.').padEnd(16)).join('')));
        });
        return lines.join('\n');
    }

    window.XushiBentoResolver = { run, buildDebugText };

    document.addEventListener('DOMContentLoaded', () => {
        run();
        let t;
        window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(run, 100); });
    });

})();

document.addEventListener('livewire:navigated', () => window.XushiBentoResolver.run());
document.addEventListener('livewire:update',    () => window.XushiBentoResolver.run());
</script>
@endonce

@php
    $gridId ??= 'xb-' . substr(md5(uniqid()), 0, 8);

    $style = collect([
        'gap'    => $gap,
        'height' => $height !== 'auto' ? $height : null,
        'margin' => $margin,
    ])->filter()->map(fn($v, $k) => "$k: $v")->implode('; ');
@endphp

@if($devmode)
<div class="xushi-bento--dev-bar">
    <button
        type="button"
        class="xushi-bento--dev-btn"
        onclick="
            const out = document.querySelector('.xushi-bento--dev-output[data-for=\'{{ $gridId }}\']');
            const on = out.classList.toggle('visible');
            this.classList.toggle('active', on);
            this.textContent = on ? 'Hide debug output' : 'Show debug output';
            if (on) out.textContent = window.XushiBentoResolver.buildDebugText('{{ $gridId }}');
        "
    >Show debug output</button>
    <button
        type="button"
        class="xushi-bento--dev-btn"
        onclick="
            const grid = document.querySelector('.{{ $gridId }}');
            const on = grid.classList.toggle('xushi-bento--dev');
            this.classList.toggle('active', on);
            this.textContent = on ? 'Hide grid outlines' : 'Show grid outlines';
        "
    >Show grid outlines</button>
    <span class="xushi-bento--dev-note">↔ Resize window to see breakpoints</span>
</div>
<pre class="xushi-bento--dev-output" data-for="{{ $gridId }}"></pre>
@endif

<div
    class="xushi-bento {{ $gridId }}"
    data-xushi-bento
    data-grid-id="{{ $gridId }}"
    data-cols="{{ $cols }}"
    style="{{ $style }}"
    {{ $attributes }}
>
    {{ $slot }}
</div>