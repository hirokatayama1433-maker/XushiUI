{{-- toast.blade.php --}}
@props([
    'duration' => 5000,
    'limit'    => 5,
    'invert'   => false,
    'position' => 'bottom-right',
])

@once
<style>
    .xushi-toast-portal {
        position: fixed;
        z-index: 9999;
        display: flex;
        gap: 0.5rem;
        width: max-content;
        max-width: min(24rem, calc(100vw - 2rem));
        pointer-events: none;
    }
    .xushi-toast {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 0.625rem;
        padding: 0.75rem 1rem;
        min-width: 280px;
        max-width: 420px;
        box-sizing: border-box;
        pointer-events: all;
        overflow: hidden;
        background:    var(--xushi-toast-bg);
        color:         var(--xushi-toast-color);
        border:        var(--xushi-border-box) solid var(--xushi-toast-border);
        border-radius: var(--xushi-radius-box);
        box-shadow:    var(--xushi-effect-shadow);
    }
    .xushi-toast:not(.xushi-toast--inverted) {
        --xushi-toast-bg:     var(--xushi-color-base-foreground-plus);
        --xushi-toast-color:  var(--xushi-color-base-content);
        --xushi-toast-border: color-mix(in srgb, var(--xushi-color-base-neutral) calc(var(--xushi-effect-border-opacity) * 100%), transparent);
    }
    .xushi-toast--inverted {
        --xushi-toast-bg:     var(--xushi-color-base-contrast);
        --xushi-toast-color:  var(--xushi-color-base-contrast-content);
        --xushi-toast-border: transparent;
    }
    .xushi-toast--success { border-left: 3px solid var(--xushi-color-success); }
    .xushi-toast--danger  { border-left: 3px solid var(--xushi-color-danger);  }
    .xushi-toast--warning { border-left: 3px solid var(--xushi-color-warning); }
    .xushi-toast--info    { border-left: 3px solid var(--xushi-color-info);    }
    .xushi-toast-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 0.1rem;
        width: 1rem;
        height: 1rem;
    }
    .xushi-toast--success .xushi-toast-icon { color: var(--xushi-color-success); }
    .xushi-toast--danger  .xushi-toast-icon { color: var(--xushi-color-danger);  }
    .xushi-toast--warning .xushi-toast-icon { color: var(--xushi-color-warning); }
    .xushi-toast--info    .xushi-toast-icon { color: var(--xushi-color-info);    }
    .xushi-toast-content {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
        flex: 1;
        min-width: 0;
    }
    .xushi-toast-heading {
        font-size: var(--xushi-font-size-sm);
        font-weight: var(--xushi-font-weight-bold);
        color: var(--xushi-toast-color);
        line-height: 1.4;
    }
    .xushi-toast-text {
        font-size: var(--xushi-font-size-sm);
        color: var(--xushi-toast-color);
        opacity: 0.75;
        line-height: 1.5;
    }
    .xushi-toast-content:not(:has(.xushi-toast-heading)) .xushi-toast-text {
        opacity: 1;
    }
    .xushi-toast-action {
        display: inline-flex;
        align-items: center;
        margin-top: 0.375rem;
        font-size: var(--xushi-font-size-sm);
        font-weight: var(--xushi-font-weight-med);
        color: var(--xushi-toast-color);
        background: color-mix(in oklch, var(--xushi-toast-color) 12%, transparent);
        border: none;
        border-radius: var(--xushi-radius-selector);
        padding: 0.25rem 0.625rem;
        cursor: pointer;
        text-decoration: none;
        transition: background 150ms ease;
    }
    .xushi-toast-action:hover {
        background: color-mix(in oklch, var(--xushi-toast-color) 20%, transparent);
    }
    .xushi-toast-close {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 1.25rem;
        height: 1.25rem;
        border: none;
        background: transparent;
        cursor: pointer;
        opacity: 0.4;
        color: var(--xushi-toast-color);
        transition: opacity 150ms ease;
        padding: 0;
        margin-top: 0.1rem;
    }
    .xushi-toast-close:hover { opacity: 1; }
    .xushi-toast-progress {
        position: absolute;
        bottom: 0; left: 0;
        height: 2px;
        width: 100%;
        background: var(--xushi-toast-color);
        opacity: 0.2;
        transform-origin: left;
        animation: xushi-shrink linear forwards;
    }
    .xushi-toast--success .xushi-toast-progress { background: var(--xushi-color-success); opacity: 0.6; }
    .xushi-toast--danger  .xushi-toast-progress { background: var(--xushi-color-danger);  opacity: 0.6; }
    .xushi-toast--warning .xushi-toast-progress { background: var(--xushi-color-warning); opacity: 0.6; }
    .xushi-toast--info    .xushi-toast-progress { background: var(--xushi-color-info);    opacity: 0.6; }
    @keyframes xushi-shrink {
        from { transform: scaleX(1); }
        to   { transform: scaleX(0); }
    }
</style>

<script>
    window._xushiToastId    = window._xushiToastId    ?? 0;
    window._xushiToastIcons = window._xushiToastIcons ?? {
        success: `<svg viewBox="0 0 20 20" fill="currentColor" style="width:1rem;height:1rem;"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd"/></svg>`,
        danger:  `<svg viewBox="0 0 20 20" fill="currentColor" style="width:1rem;height:1rem;"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd"/></svg>`,
        warning: `<svg viewBox="0 0 20 20" fill="currentColor" style="width:1rem;height:1rem;"><path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>`,
        info:    `<svg viewBox="0 0 20 20" fill="currentColor" style="width:1rem;height:1rem;"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>`,
    };
    window.Xushi       = window.Xushi ?? {};
    window.Xushi.toast = window.Xushi.toast ?? function (textOrOptions, extra = {}) {
        const detail = typeof textOrOptions === 'string'
            ? { text: textOrOptions, ...extra }
            : textOrOptions;
        window.dispatchEvent(new CustomEvent('xushi-toast', { detail }));
    };
</script>
@endonce

{{-- Portal singleton — only the first placement wins --}}
@php
    // Static flag — survives across multiple renders in the same request
    static $xushiToastRendered = false;
    if ($xushiToastRendered) { return; }
    $xushiToastRendered = true;

    $positionMap = [
        'top-left'      => 'top:4rem;    left:1.25rem;  transform:none;             align-items:flex-start;',
        'top-center'    => 'top:4rem;    left:50%;      transform:translateX(-50%); align-items:center;',
        'top-right'     => 'top:4rem;    right:1.25rem; transform:none;             align-items:flex-end;',
        'bottom-left'   => 'bottom:1.25rem; left:1.25rem;  transform:none;             align-items:flex-start;',
        'bottom-center' => 'bottom:1.25rem; left:50%;      transform:translateX(-50%); align-items:center;',
        'bottom-right'  => 'bottom:1.25rem; right:1.25rem; transform:none;             align-items:flex-end;',
    ];
    $posStyle = $positionMap[$position] ?? $positionMap['bottom-center'];
    $isTop    = str_starts_with($position, 'top');
    $flexDir  = $isTop ? 'column' : 'column-reverse';
@endphp

<div
    x-data="{
        toasts:   [],
        duration: {{ $duration }},
        limit:    {{ $limit }},
        invert:   {{ $invert ? 'true' : 'false' }},

        add({ heading, text, variant = 'base', duration: d, action, link, invert: perInvert }) {
            const id  = ++window._xushiToastId;
            const dur = d ?? this.duration;
            if (this.toasts.length >= this.limit) this.dismiss(this.toasts[0].id);
            this.toasts.push({ id, heading, text, variant, duration: dur,
                action: action ?? null, link: link ?? null,
                visible: true, invert: perInvert ?? this.invert });
            if (dur > 0) setTimeout(() => this.dismiss(id), dur);
        },

        dismiss(id) {
            const t = this.toasts.find(t => t.id === id);
            if (t) t.visible = false;
            setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
        },

        icon(variant) { return window._xushiToastIcons[variant] ?? ''; },

        fireAction(toast) {
            if (toast.action?.event) {
                window.dispatchEvent(new CustomEvent(toast.action.event, {
                    detail: toast.action.params ?? {}, bubbles: true,
                }));
            }
            if (toast.action?.dismiss !== false) this.dismiss(toast.id);
        },
    }"
    @xushi-toast.window="add($event.detail)"
    class="xushi-toast-portal"
    style="flex-direction:{{ $flexDir }}; {{ $posStyle }}"
    aria-live="polite"
    aria-atomic="false"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="xushi-toast"
            :class="{
                [`xushi-toast--${toast.variant}`]: toast.variant !== 'base',
                'xushi-toast--inverted': toast.invert,
            }"
        >
            <span
                class="xushi-toast-icon"
                x-show="toast.variant && toast.variant !== 'base'"
                x-html="icon(toast.variant)"
            ></span>

            <div class="xushi-toast-content">
                <p class="xushi-toast-heading" x-show="toast.heading" x-text="toast.heading"></p>
                <p class="xushi-toast-text"    x-show="toast.text"    x-text="toast.text"></p>

                <template x-if="toast.action && !toast.action.href">
                    <button type="button" class="xushi-toast-action"
                        @click="fireAction(toast)" x-text="toast.action.label"></button>
                </template>

                <template x-if="toast.action && toast.action.href">
                    <a class="xushi-toast-action"
                        :href="toast.action.href"
                        :target="toast.action.target ?? null"
                        x-text="toast.action.label"></a>
                </template>

                <template x-if="toast.link">
                    <a class="xushi-toast-action"
                        :href="toast.link.href"
                        :target="toast.link.target ?? null"
                        x-text="toast.link.label"></a>
                </template>
            </div>

            <button type="button" class="xushi-toast-close"
                @click="dismiss(toast.id)" aria-label="Dismiss">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    style="width:0.875rem;height:0.875rem;">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>

            <div class="xushi-toast-progress"
                x-show="toast.duration > 0"
                :style="`animation-duration:${toast.duration}ms`"></div>
        </div>
    </template>
</div>