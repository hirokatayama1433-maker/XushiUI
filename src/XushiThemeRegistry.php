<?php

namespace Xushi\UI;

class XushiThemeRegistry
{
    protected static array $defaults = [
        'base'       => 'neutral-light',
        'accent'     => 'neutral',
        'radius'     => 'default',
        'border'     => 'default',
        'spacing'    => 'comfortable',
        'typography' => 'default',
    ];

    public static function getDefaults(): array
    {
        return static::$defaults;
    }

    public static function setDefault(string $group, string $value): void
    {
        if (! array_key_exists($group, static::$defaults)) {
            throw new \InvalidArgumentException("Unknown Xushi theme group [{$group}].");
        }

        static::$defaults[$group] = $value;
    }

    public static function bases(): array
    {
        return array_keys(XushiThemes::$bases);
    }

    public static function accents(): array
    {
        return array_keys(XushiThemes::$accents);
    }

    public static function radii(): array
    {
        return array_keys(XushiThemes::$radii);
    }

    public static function borders(): array
    {
        return array_keys(XushiThemes::$borders);
    }

    public static function spacings(): array
    {
        return array_keys(XushiThemes::$spacings);
    }

    public static function typographies(): array
    {
        return array_keys(XushiThemes::$typographies);
    }

    /**
     * Parse HTML attributes into a resolved theme array.
     * Any missing or invalid group falls back to its default.
     */
    public static function parse(array $attributes = []): array
    {
        $resolved = static::$defaults;

        foreach ($resolved as $group => $default) {
            $value = $attributes[$group] ?? $default;

            $valid = match ($group) {
                'base'       => isset(XushiThemes::$bases[$value]),
                'accent'     => isset(XushiThemes::$accents[$value]),
                'radius'     => isset(XushiThemes::$radii[$value]),
                'border'     => isset(XushiThemes::$borders[$value]),
                'spacing'    => isset(XushiThemes::$spacings[$value]),
                'typography' => isset(XushiThemes::$typographies[$value]),
                default      => false,
            };

            $resolved[$group] = $valid ? $value : $default;
        }

        return $resolved;
    }

    /**
     * Compile flat token array from resolved theme groups.
     */
    public static function tokens(array $attributes = []): array
    {
        $parsed = static::parse($attributes);

        return array_merge(
            XushiThemes::$bases[$parsed['base']],
            XushiThemes::$accents[$parsed['accent']],
            XushiThemes::$radii[$parsed['radius']],
            XushiThemes::$borders[$parsed['border']],
            XushiThemes::$spacings[$parsed['spacing']],
            XushiThemes::$typographies[$parsed['typography']],
        );
    }

    /**
     * Extract data-xushi-* attributes from an HTML element attribute array.
     * e.g. ['data-xushi-base' => 'neutral-dark'] → ['base' => 'neutral-dark']
     */
    public static function extractAttributes(array $htmlAttributes): array
    {
        $theme = [];

        foreach ($htmlAttributes as $key => $value) {
            if (str_starts_with($key, 'data-xushi-')) {
                $group = substr($key, strlen('data-xushi-'));
                $theme[$group] = $value;
            }
        }

        return $theme;
    }
}