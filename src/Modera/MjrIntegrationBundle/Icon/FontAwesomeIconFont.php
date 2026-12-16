<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Icon;

use Modera\MjrIntegrationBundle\Model\FontAwesome;

/**
 * FontAwesome by the prefixes it uses itself, `{fa,fas,far,fal,fab}:<name>`: `fa` without a style (as
 * `FontAwesome::resolve()` reads a bare name), the others with one.
 *
 * @copyright 2026 Modera Foundation
 */
final class FontAwesomeIconFont implements IconFontInterface
{
    // without a style
    public const PREFIX = 'fa';

    // with a style: solid, regular, light, brands
    public const STYLE_PREFIXES = ['fas', 'far', 'fal', 'fab'];

    public function glyph(string $name, string $prefix): ?string
    {
        return FontAwesome::resolve($name, self::PREFIX === $prefix ? null : $prefix);
    }

    public function icon(string $glyph): ?string
    {
        return FontAwesome::prefixedName($glyph);
    }
}
