@props([
    'label' => '',
    'name' => null,
    'active' => false,
    'background' => null,
    'color' => null,
    'radius' => null,
    'icon' => 'square-x',
])

@once
    <style>
        .xushinavtree {
            display: flex;
            flex-direction: column;
            height: auto;
        }

        .xushinavtree .navtree-items .xushi-navitem-no-icon > a,
        .xushinavtree .navtree-items .xushi-navitem-no-icon > button,
        .xushi-navtree-flyout .xushi-navitem-no-icon > a,
        .xushi-navtree-flyout .xushi-navitem-no-icon > button {
            padding-left: 10px !important;
        }

        .xushinavtree.navtree-open > button .navtree-chevron {
            transform: rotate(180deg);
        }

        .xushinavtree > .navtree-items {
            display: grid;
            grid-template-rows: 0fr;
            overflow: hidden;
            opacity: 0;
            transition: grid-template-rows 280ms cubic-bezier(0.4,0,0.2,1), opacity 150ms ease;
        }

        .xushinavtree.navtree-open > .navtree-items {
            grid-template-rows: 1fr;
            opacity: 1;
        }

        .xushinavtree > .navtree-items > .navtree-items-content {
            min-height: 0;
            overflow: hidden;
        }

        /* Flyout is teleported outside the sidebar but still matches collapsed text-hide rules */
        html.sidebar-collapsed .xushi-navtree-flyout .xushi-sb-text {
            opacity: 1;
            max-width: none;
            pointer-events: auto;
        }
    </style>
@endonce

@once('xushi-navtree-dropdown-alpine')
<script>
    window.xushiNavtreeDropdown ??= function xushiNavtreeDropdown() {
        return {
            open: false,
            _id: null,
            hideTimeout: null,
            _reposition: null,
            _panel: null,
            _parentDropdown: null,

            init() {
                window.__xushiNavtreeDropdowns ??= new Set();
                window.__xushiNavtreeDropdowns.add(this);
                window.addEventListener('xushi:sidebar-toggled', () => this.hide());
            },

            cancelHide() {
                if (this.hideTimeout) { clearTimeout(this.hideTimeout); this.hideTimeout = null; }
            },
            startReposition(trigger) {
                this.stopReposition();
                this._reposition = () => {
                    if (this._panel) xushiPosition(trigger, this._panel);
                };
                window.addEventListener('scroll', this._reposition, { passive: true, capture: true });
                window.addEventListener('resize', this._reposition, { passive: true });
            },
            stopReposition() {
                if (!this._reposition) return;
                window.removeEventListener('scroll', this._reposition, { capture: true });
                window.removeEventListener('resize', this._reposition);
                this._reposition = null;
            },
            show(trigger, panel) {
                this._panel = panel ?? this._panel;
                this.cancelHide();
                this._parentDropdown = null;
                window.__xushiNavtreeDropdowns ??= new Set();
                window.__xushiNavtreeDropdowns.add(this);
                for (const active of window.__xushiNavtreeDropdowns) {
                    if (active === this || !active.open) continue;
                    if (active._panel?.contains(trigger)) {
                        this._parentDropdown ??= active;
                        active.cancelHide();
                    } else {
                        active.hide();
                    }
                }
                if (!this._id) {
                    this._id = Symbol();
                    XushiOverlayStack.push({ id: this._id, type: 'positioned', hide: () => this.hide() });
                }
                this.open = true;
                this.$nextTick(() => {
                    xushiPosition(trigger, this._panel);
                    this.startReposition(trigger);
                });
            },
            toggle(trigger, panel) {
                if (this.open) {
                    this.hide();
                } else {
                    this.show(trigger, panel);
                }
            },
            hide() {
                this.cancelHide();
                this.open = false;
                this.stopReposition();
                const dropdowns = window.__xushiNavtreeDropdowns;
                if (dropdowns) {
                    for (const child of [...dropdowns]) {
                        let parent = child._parentDropdown;
                        while (parent) {
                            if (parent === this) {
                                child.hide();
                                break;
                            }
                            parent = parent._parentDropdown;
                        }
                    }
                    dropdowns.delete(this);
                }
                this._parentDropdown = null;
                if (this._id) { XushiOverlayStack.pop(this._id); this._id = null; }
            },
            hideSoon(delay = 180) {
                this.cancelHide();
                this.hideTimeout = setTimeout(() => { this.hide(); this.hideTimeout = null; }, delay);
            },
            registerPanel(el) {
                this._panel = el;
            },
        };
    };

    document.addEventListener('alpine:init', () => {
        if (typeof Alpine === 'undefined') return;
        Alpine.data('xushiNavtreeDropdown', window.xushiNavtreeDropdown);
    });
</script>
@endonce

@php
    $resolvedLabel = $name ?? $label;
    $bg = $background ?? ($active ? 'var(--xushi-color-base-foreground)' : 'var(--xushi-color-sidebar)');
    $fg = $color ?? ($active ? 'var(--xushi-color-base-content)' : 'var(--xushi-color-sidebar-content)');
    $rad = $radius ?? 'var(--xushi-radius-field)';
    $baseStyle = "
        margin-left: 2px;
        margin-right: 2px;
        height: 36px;
        display: flex;
        align-items: center;
        width: calc(100% - 4px);
        border-radius: {$rad};
        cursor: pointer;
        transition: background 150ms ease, color 150ms ease;
        border: none;
        box-sizing: border-box;
        font-family: inherit;
        padding: 0px;
        background: {$bg};
        color: {$fg};
    ";
        $hoverBg = $background ?? 'var(--xushi-color-accent)';
    $hoverColor = $color ?? 'var(--xushi-color-accent-content)';
@endphp

<div
    x-data="xushiNavtreeDropdown()"
    class="xushinavtree"
    style="display:flex; flex-direction:column; position:relative; overflow:visible;"
>
    <button
        type="button"
        {{ $attributes->except('class') }}
        style="{{ $baseStyle }}"
        x-ref="trigger"
        x-on:mouseenter="
            if (document.documentElement.classList.contains('sidebar-collapsed') && !$el.closest('.xushi-navtree-flyout')) {
                cancelHide();
                show($refs.trigger, _panel);
            }
        "
        x-on:mouseleave="
            if (document.documentElement.classList.contains('sidebar-collapsed') && !$el.closest('.xushi-navtree-flyout')) {
                hideSoon(220);
            }
        "
        @if(!$active)
            onmouseover="
                this.style.background='{{ $hoverBg }}';
                this.style.color='{{ $hoverColor }}';
            "
            onmouseout="
                this.style.background='{{ $background ?? 'var(--xushi-custom-sidebar-item-bg)' }}';
                this.style.color='{{ $color ?? 'var(--xushi-custom-sidebar-content)' }}';
            "
        @endif
        x-on:click="
            const isCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
            const isInsideFlyout = $el.closest('.xushi-navtree-flyout');

            if (isCollapsed && !isInsideFlyout) {
                show($refs.trigger, _panel);
                return;
            }

            const tree = $el.closest('.xushinavtree');
            const items = tree.querySelector(':scope > .navtree-items');
            const chevron = tree.querySelector(':scope > button .navtree-chevron');
            if (!items || !chevron) return;
            const isOpen = tree.classList.contains('navtree-open');
            const nextOpen = !isOpen;

            if (nextOpen) {
                chevron.style.transform = 'rotate(180deg)';
                tree.classList.add('navtree-open');
            } else {
                chevron.style.transform = 'rotate(0deg)';
                tree.classList.remove('navtree-open');
            }
        "
    >
        <div style="flex-shrink:0; width:40px; height:36px; display:flex; justify-content:center; align-items:center;">
            <xushi:icon name="{{ $icon }}" size="18px"/>
        </div>

        <span class="xushi-sb-text" style="font-size:0.875rem; flex:1; text-align:left; display:flex; align-items:center; min-width:0;">
            {{ $resolvedLabel }}
        </span>

        <span class="xushi-sb-text" style="display:flex; align-items:center; padding-right:0.75rem;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor"
                class="navtree-chevron"
                style="width:0.75rem; height:0.75rem; transition:transform 280ms cubic-bezier(0.4,0,0.2,1); transform:rotate(0deg);">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </span>
    </button>

    {{-- Expanded in-place children --}}
    <div
        class="navtree-items"
        style="position:relative; top:4px;"
    >
        <div class="navtree-items-content" style="display:flex; flex-direction:column; gap:4px; padding-left:38px; position:relative;">
            <span
                aria-hidden="true"
                style="position:absolute; left:18px; top:4px; bottom:4px; width:1.5px; border-radius:9999px; background-color: var(--xushi-color-base-neutral);"
            ></span>

            {{ $slot }}
        </div>
    </div>
    <template x-teleport="body">
        <div
            x-init="registerPanel($el)"
            class="xushi-navtree-flyout"
            x-show="open && document.documentElement.classList.contains('sidebar-collapsed')"
            x-cloak
            data-xushi-placement="right-start"
            data-xushi-hover-group="sidebar-navtree"
            x-on:mouseenter="cancelHide(); show($refs.trigger, _panel)"
            x-on:mouseleave="hideSoon(220)"
            x-on:click.outside="hide()"
            x-on:click.stop
            x-bind:class="open ? 'xushi-dropdown-enter' : 'xushi-dropdown-leave'"
            style="
                position: fixed;
                z-index: var(--xushi-z-dropdown);
                min-width: 200px;
                max-height: calc(100vh - 16px);
                background: var(--xushi-color-base-background-plus);
                border-radius: var(--xushi-radius-box);
                border: 1px solid var(--xushi-color-base-neutral);
                box-shadow: var(--xushi-shadow);
                overflow-x: hidden;
                overflow-y: auto;
            "
        >
            <div style="padding:0.5rem 0.75rem; font-size:0.7rem; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--xushi-color-base-content); opacity:0.5; border-bottom:1px solid var(--xushi-color-base-border);">
                {{ $resolvedLabel }}
            </div>
            <div
                style="padding:0.375rem; display:flex; flex-direction:column; gap:4px;"
                x-on:click="if (!$event.target.closest('.xushinavtree > button')) hide()"
            >
                {{ $slot }}
            </div>
        </div>
    </template>
</div>