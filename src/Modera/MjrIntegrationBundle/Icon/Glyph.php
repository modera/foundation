<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Icon;

/**
 * The icon of a section or a menu item, given explicitly, in one of two forms told apart by the string itself:
 *
 * - a ready ExtJS glyph, `<code>@<font>`: as is;
 * - an icon font's prefix and a name, `<prefix>:<name>`: the glyph the font makes of it.
 *
 * A bare `<name>` is read only when the project names the prefix it stands for (`prefix_of_bare_names`, for icons
 * written before the prefixes); otherwise it is no icon. A bundle that shows an icon takes it from its own
 * configuration (`icons:`), so a project changes an icon there, for the one place it means.
 *
 * ExtJS gets the glyph (`resolve()`); a client that draws icons by name gets one form for all of them,
 * `<prefix>:<name>` (`icon()`), and picks the library by the prefix. Sections are made with `new`, so the fonts and
 * the project's setting are kept here, statically, as `FontAwesome` keeps its metadata: FontAwesome is built in,
 * another font registers itself when its bundle boots, the setting comes from MjrIntegrationBundle's configuration.
 *
 * @copyright 2026 Modera Foundation
 */
final class Glyph
{
    /**
     * @var array<string, IconFontInterface>|null by prefix
     */
    private static ?array $fonts = null;

    // the prefix a bare name stands for; none: a bare name is no icon
    private static ?string $prefixOfBareNames = null;

    public static function register(IconFontInterface $font, string ...$prefixes): void
    {
        $fonts = self::fonts();
        foreach ($prefixes as $prefix) {
            $fonts[$prefix] = $font;
        }
        self::$fonts = $fonts;
    }

    /**
     * The project's setting: the prefix a bare name stands for (null: a bare name is no icon).
     */
    public static function configure(?string $prefixOfBareNames): void
    {
        self::$prefixOfBareNames = $prefixOfBareNames;
    }

    /**
     * The ExtJS glyph of an icon; null for an empty value, an unknown prefix, a name its font doesn't have or a bare
     * name the project doesn't read.
     */
    public static function resolve(?string $icon): ?string
    {
        $icon = self::explicit($icon);
        if (null === $icon) {
            return null;
        }
        if (\str_contains($icon, '@')) {
            return $icon;
        }

        [$prefix, $name] = \explode(':', $icon, 2);
        $fonts = self::fonts();

        return isset($fonts[$prefix]) ? $fonts[$prefix]->glyph($name, $prefix) : null;
    }

    /**
     * An icon as `<prefix>:<name>`: a prefixed one as is (null for an unknown prefix), a glyph as the font whose glyph
     * it is names it (null when none does), a bare name as the project reads it.
     */
    public static function icon(?string $icon): ?string
    {
        $icon = self::explicit($icon);
        if (null === $icon) {
            return null;
        }

        $fonts = self::fonts();
        if (\str_contains($icon, '@')) {
            foreach (\array_unique($fonts, \SORT_REGULAR) as $font) {
                $prefixed = $font->icon($icon);
                if (null !== $prefixed) {
                    return $prefixed;
                }
            }

            return null;
        }

        return isset($fonts[\explode(':', $icon, 2)[0]]) ? $icon : null;
    }

    /**
     * Back to the built-in font only and no project setting.
     *
     * @internal for tests
     */
    public static function reset(): void
    {
        self::$fonts = null;
        self::$prefixOfBareNames = null;
    }

    /**
     * The icon written explicitly, a bare name with the project's prefix: a glyph or `<prefix>:<name>`, null for an
     * empty value or a bare name the project doesn't read.
     */
    private static function explicit(?string $icon): ?string
    {
        if (null === $icon || '' === $icon) {
            return null;
        }
        if (\str_contains($icon, '@') || 1 === \preg_match('/^[a-z]+:.+$/', $icon)) {
            return $icon;
        }

        return null === self::$prefixOfBareNames ? null : self::$prefixOfBareNames.':'.$icon;
    }

    /**
     * @return array<string, IconFontInterface>
     */
    private static function fonts(): array
    {
        if (null === self::$fonts) {
            $fontAwesome = new FontAwesomeIconFont();
            self::$fonts = [FontAwesomeIconFont::PREFIX => $fontAwesome];
            foreach (FontAwesomeIconFont::STYLE_PREFIXES as $prefix) {
                self::$fonts[$prefix] = $fontAwesome;
            }
        }

        return self::$fonts;
    }
}
