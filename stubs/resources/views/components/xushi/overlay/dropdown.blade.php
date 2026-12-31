@props([
    'padding'    => null,
    'radius'     => null,
    'shadow'     => null,
    'background' => null,
    'minwidth'   => '12rem',
    'margin'     => null,
    'placement'  => 'bottom-start',
])

@once
<style>
    .xushi-dropdown-panel {
        position: fixed;
        z-index: var(--xushi-z-dropdown, 800);
        background: var(--xushi-color-base-foreground-plus);
        border: var(--xushi-border-box) solid color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
        border-radius: var(--xushi-radius-box);
        box-shadow: var(--xushi-effect-shadow);
        overflow: hidden;
        min-width: 160px;
        box-sizing: border-box;
        padding: var(--xushi-pad-card);
    }

    /* Use unique class names that don't clash with xushi.js animation classes */
    .xushi-dd-in        { transition: opacity 150ms ease, transform 150ms ease; }
    .xushi-dd-in-start  { opacity: 0; transform: scale(0.97) translateY(-4px); }
    .xushi-dd-in-end    { opacity: 1; transform: scale(1) translateY(0); }
    .xushi-dd-out       { transition: opacity 100ms ease, transform 100ms ease; }
    .xushi-dd-out-start { opacity: 1; transform: scale(1) translateY(0); }
    .xushi-dd-out-end   { opacity: 0; transform: scale(0.97) translateY(-4px); }
</style>
@endonce

<div
    x-data="{
        open: false,
        _id: null,
        _panel: null,
        _reposition: null,
        _clickHandler: null,
        hideTimeout: null,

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

        startClickWatcher(trigger, panel) {
            this.stopClickWatcher();
            this._clickHandler = (e) => {
                if (!this.open) return;
                if (trigger && trigger.contains(e.target)) return;
                if (panel   && panel.contains(e.target))   return;
                this.hide();
            };
            setTimeout(() => window.addEventListener('click', this._clickHandler), 0);
        },

        stopClickWatcher() {
            if (!this._clickHandler) return;
            window.removeEventListener('click', this._clickHandler);
            this._clickHandler = null;
        },

        show(trigger, panel) {
            this._panel = panel ?? this._panel;
            this.cancelHide();
            if (!this._id) {
                this._id = Symbol();
                window.XushiOverlayStack?.push({ id: this._id, type: 'positioned', hide: () => this.hide() });
            }
            this.open = true;
            this.$nextTick(() => {
                xushiPosition(trigger, this._panel);
                this.startReposition(trigger);
                this.startClickWatcher(trigger, this._panel);
            });
        },

        toggle(trigger, panel) {
            this._panel = panel ?? this._panel;
            this.cancelHide();
            if (this.open) { this.hide(); return; }
            this.show(trigger, panel);
        },

        hide() {
            if (!this.open && !this._id) return; // guard double-hide
            this.cancelHide();
            this.open = false;
            this.stopReposition();
            this.stopClickWatcher();
            if (this._id) {
                const id = this._id;
                this._id = null;
                window.XushiOverlayStack?.pop(id);
            }
        },

        hideSoon(delay = 180) {
            this.cancelHide();
            this.hideTimeout = setTimeout(() => { this.hide(); this.hideTimeout = null; }, delay);
        },
    }"
    @xushi-sidebar-toggled.window="hide()"
    class="xushi-dropdown-root"
    style="position:relative; display:inline-flex;"
    {{ $attributes->except(['class', 'style']) }}
>
    @isset($trigger)
        <div x-ref="trigger" @click="toggle($refs.trigger, $refs.panel)">
            {{ $trigger }}
        </div>
    @endisset

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-ref="panel"
            x-transition:enter="xushi-dd-in"
            x-transition:enter-start="xushi-dd-in-start"
            x-transition:enter-end="xushi-dd-in-end"
            x-transition:leave="xushi-dd-out"
            x-transition:leave-start="xushi-dd-out-start"
            x-transition:leave-end="xushi-dd-out-end"
            @keydown.window.escape="if (open) hide()"
            @click.stop
            class="xushi-dropdown-panel"
            data-xushi-placement="{{ $placement }}"
            style="{{ collect(['padding'=>$padding,'border-radius'=>$radius,'box-shadow'=>$shadow,'background'=>$background,'min-width'=>$minwidth,'margin'=>$margin])->filter()->map(fn($v,$k)=>"$k:$v")->implode(';') }}"
        >
            {{ $slot }}
        </div>
    </template>
</div>