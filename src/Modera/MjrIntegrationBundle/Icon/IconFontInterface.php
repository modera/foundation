<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Icon;

/**
 * An icon font a section or a menu item can name icons of as `<prefix>:<name>`, registered with {@see Glyph} under
 * its prefixes; a font other than the built-in FontAwesome registers itself from its bundle.
 *
 * @copyright 2026 Modera Foundation
 */
interface IconFontInterface
{
    /**
     * The ExtJS glyph of an icon of the font, `<code>@<font>`.
     *
     * @param string $name   the icon's name, after the prefix
     * @param string $prefix the prefix it was named with, one of those the font is registered under
     */
    public function glyph(string $name, string $prefix): ?string;

    /**
     * The reverse of glyph(): `<prefix>:<name>` of a glyph of the font, or null when the glyph isn't the font's.
     */
    public function icon(string $glyph): ?string;
}
