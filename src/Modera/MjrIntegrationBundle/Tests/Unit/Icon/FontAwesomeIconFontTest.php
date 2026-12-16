<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Tests\Unit\Icon;

use Modera\MjrIntegrationBundle\Icon\FontAwesomeIconFont;
use Modera\MjrIntegrationBundle\Model\FontAwesome;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @copyright 2026 Modera Foundation
 */
#[CoversClass(FontAwesomeIconFont::class)]
#[CoversClass(FontAwesome::class)]
final class FontAwesomeIconFontTest extends TestCase
{
    #[Test]
    #[DataProvider('iconProvider')]
    public function glyphAndBack(string $name, string $prefix, string $prefixed): void
    {
        $font = new FontAwesomeIconFont();
        $glyph = $font->glyph($name, $prefix);

        $this->assertIsString($glyph);
        $this->assertSame($prefixed, $font->icon($glyph));
    }

    public static function iconProvider(): \Generator
    {
        yield 'solid' => ['cubes', 'fas', 'fas:cubes'];
        yield 'regular' => ['bell', 'far', 'far:bell'];
        yield 'brands' => ['github', 'fab', 'fab:github'];
        yield 'no style takes the default one' => ['cubes', 'fa', 'fas:cubes'];
    }

    #[Test]
    #[DataProvider('foreignProvider')]
    public function foreignGlyphHasNoName(string $glyph): void
    {
        $this->assertNull((new FontAwesomeIconFont())->icon($glyph));
    }

    public static function foreignProvider(): \Generator
    {
        yield 'another font' => ['xf1b3@OtherFont'];
        yield 'unknown code' => ['x1@FontAwesomeSolid'];
        yield 'not a glyph' => ['cubes'];
    }
}
