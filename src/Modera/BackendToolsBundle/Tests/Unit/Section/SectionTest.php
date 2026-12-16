<?php

declare(strict_types=1);

namespace Modera\BackendToolsBundle\Tests\Unit\Section;

use Modera\BackendToolsBundle\Section\Section;
use Modera\MjrIntegrationBundle\Icon\Glyph;
use Modera\MjrIntegrationBundle\Icon\IconFontInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @copyright 2026 Modera Foundation
 */
#[CoversClass(Section::class)]
final class SectionTest extends TestCase
{
    protected function setUp(): void
    {
        $font = $this->createMock(IconFontInterface::class);
        $font->method('glyph')->willReturnCallback(
            static fn (string $name): ?string => 'name' === $name ? 'x1@SampleFont' : null,
        );
        Glyph::register($font, 'sample');
    }

    protected function tearDown(): void
    {
        Glyph::reset();
    }

    #[Test]
    #[DataProvider('iconProvider')]
    public function glyphAndIcon(string $icon, string $glyph, ?string $prefixed): void
    {
        $section = new Section('Name', 'section', '', $icon);

        $this->assertSame($glyph, $section->getGlyph());
        $this->assertSame($prefixed, $section->getIcon());
    }

    public static function iconProvider(): \Generator
    {
        yield 'ready glyph no font names' => ['x2@OtherFont', 'x2@OtherFont', null];
        yield 'font prefix' => ['sample:name', 'x1@SampleFont', 'sample:name'];
        yield 'name the font lacks' => ['sample:missing', '', 'sample:missing'];
        yield 'none' => ['', '', null];
    }
}
