<?php

namespace Xushi\UI;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class XushiAssetManager
{
    public const THEME_STORAGE_KEY = 'xushi-theme';

    public static function boot(): void
    {
        $instance = new static();
        $instance->registerRoutes();
    }

    protected function registerRoutes(): void
    {
        Route::get('/xushi/xushi.css', [static::class, 'css']);
        Route::get('/xushi/xushi.js', [static::class, 'js']);
    }

    public function css(): mixed
    {
        return $this->pretendResponseIsFile(__DIR__ . '/../stubs/resources/css/xushi.css', 'text/css');
    }

    public function js(): mixed
    {
        return $this->pretendResponseIsFile(__DIR__ . '/../stubs/resources/js/xushi.js', 'text/javascript');
    }

    public static function renderStyles(): string
    {
        $version = filemtime(__DIR__ . '/../stubs/resources/css/xushi.css');

        return static::criticalThemeStyles() . "\n"
            . '<link rel="stylesheet" href="' . url('/xushi/xushi.css?v=' . $version) . '">';
    }

    public static function renderScripts(): string
    {
        $version = filemtime(__DIR__ . '/../stubs/resources/js/xushi.js');

        return '<script src="' . url('/xushi/xushi.js?v=' . $version) . '" defer></script>';
    }

    public static function renderAppearance(): string
    {
        return static::appearanceScript();
    }

    protected static function appearanceScript(): string
    {
        $flags = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;

        $script = <<<'JS'
(function () {
    var bases        = __BASES__;
    var accents      = __ACCENTS__;
    var radii        = __RADII__;
    var borders      = __BORDERS__;
    var spacings     = __SPACINGS__;
    var typographies = __TYPOGRAPHIES__;
    var defaults     = __DEFAULTS__;
    var STORAGE      = __STORAGE__;
    var applied      = [];
    var root         = document.documentElement;

    function readAttributes() {
        return {
            base:       root.getAttribute('data-xushi-base')       || defaults.base,
            accent:     root.getAttribute('data-xushi-accent')     || defaults.accent,
            radius:     root.getAttribute('data-xushi-radius')     || defaults.radius,
            border:     root.getAttribute('data-xushi-border')     || defaults.border,
            spacing:    root.getAttribute('data-xushi-spacing')    || defaults.spacing,
            typography: root.getAttribute('data-xushi-typography') || defaults.typography,
        };
    }

    function compile(attrs) {
        var base       = (attrs && attrs.base)       || defaults.base;
        var accent     = (attrs && attrs.accent)     || defaults.accent;
        var radius     = (attrs && attrs.radius)     || defaults.radius;
        var border     = (attrs && attrs.border)     || defaults.border;
        var spacing    = (attrs && attrs.spacing)    || defaults.spacing;
        var typography = (attrs && attrs.typography) || defaults.typography;

        // fall back to defaults if any group is unknown
        if (!bases[base])              base       = defaults.base;
        if (!accents[accent])          accent     = defaults.accent;
        if (!radii[radius])            radius     = defaults.radius;
        if (!borders[border])          border     = defaults.border;
        if (!spacings[spacing])        spacing    = defaults.spacing;
        if (!typographies[typography]) typography = defaults.typography;

        var tokens = Object.assign(
            {},
            bases[base],
            accents[accent],
            radii[radius],
            borders[border],
            spacings[spacing],
            typographies[typography]
        );

        applied.forEach(function (k) {
            if (!(k in tokens)) root.style.removeProperty(k);
        });
        for (var k in tokens) root.style.setProperty(k, tokens[k]);
        applied = Object.keys(tokens);

        var mode = base.endsWith('-dark') ? 'dark' : 'light';
        root.style.colorScheme = mode;
        root.setAttribute('data-xushi-base', base);
        root.setAttribute('data-xushi-accent', accent);
        root.setAttribute('data-xushi-radius', radius);
        root.setAttribute('data-xushi-border', border);
        root.setAttribute('data-xushi-spacing', spacing);
        root.setAttribute('data-xushi-typography', typography);
        root.setAttribute('data-xushi-mode', mode);

        return { base, accent, radius, border, spacing, typography };
    }

    // restore from localStorage if available
    var stored = null;
    try {
        var raw = localStorage.getItem(STORAGE);
        if (raw) stored = JSON.parse(raw);
    } catch (e) {}

    compile(stored || readAttributes());

    window.XushiCompile         = compile;
    window.XushiReadAttributes  = readAttributes;
    window.XushiDefaults        = defaults;
    window.XushiThemeStorageKey = STORAGE;

    // persist theme on change
    window.XushiSetTheme = function (attrs) {
        var result = compile(attrs);
        try { localStorage.setItem(STORAGE, JSON.stringify(result)); } catch (e) {}
    };

    try {
        if (localStorage.getItem('xushi-sidebar') === 'true') root.classList.add('sidebar-collapsed');
    } catch (e) {}
})();
JS;

        $script = str_replace(
            ['__BASES__', '__ACCENTS__', '__RADII__', '__BORDERS__', '__SPACINGS__', '__TYPOGRAPHIES__', '__DEFAULTS__', '__STORAGE__'],
            [
                json_encode(XushiThemes::$bases, $flags),
                json_encode(XushiThemes::$accents, $flags),
                json_encode(XushiThemes::$radii, $flags),
                json_encode(XushiThemes::$borders, $flags),
                json_encode(XushiThemes::$spacings, $flags),
                json_encode(XushiThemes::$typographies, $flags),
                json_encode(XushiThemeRegistry::getDefaults(), $flags),
                json_encode(static::THEME_STORAGE_KEY, $flags),
            ],
            $script
        );

        return '<script data-xushi-appearance>' . "\n" . $script . "\n" . '</script>';
    }

    protected static function criticalThemeStyles(): string
    {
        $tokens = XushiThemeRegistry::tokens();
        $defaults = XushiThemeRegistry::getDefaults();
        $mode = str_ends_with($defaults['base'], '-dark') ? 'dark' : 'light';

        $css = 'color-scheme:' . $mode . ';';

        foreach ($tokens as $name => $value) {
            $css .= $name . ':' . $value . ';';
        }

        return '<style data-xushi-critical-theme>:root{' . $css . '}</style>';
    }

    protected function pretendResponseIsFile(string $file, string $contentType): mixed
    {
        $lastModified = filemtime($file);

        return $this->cachedFileResponse(
            $file,
            $contentType,
            $lastModified,
            fn ($headers) => response()->file($file, $headers)
        );
    }

    protected function cachedFileResponse(string $filename, string $contentType, int $lastModified, callable $downloadCallback): mixed
    {
        $expires = strtotime('+1 year');
        $cacheControl = 'public, max-age=31536000';

        if ($this->matchesCache($lastModified)) {
            return response('', 304, [
                'Expires' => $this->httpDate($expires),
                'Cache-Control' => $cacheControl,
            ]);
        }

        return $downloadCallback([
            'Content-Type' => $contentType,
            'Expires' => $this->httpDate($expires),
            'Cache-Control' => $cacheControl,
            'Last-Modified' => $this->httpDate($lastModified),
        ]);
    }

    protected function matchesCache(int $lastModified): bool
    {
        $ifModifiedSince = app(Request::class)->header('if-modified-since');

        return $ifModifiedSince !== null && @strtotime($ifModifiedSince) === $lastModified;
    }

    protected function httpDate(int $timestamp): string
    {
        return sprintf('%s GMT', gmdate('D, d M Y H:i:s', $timestamp));
    }
}