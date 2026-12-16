<?php

declare(strict_types=1);

namespace Modera\BackendToolsSettingsBundle\Tests\Unit\Section;

use Modera\BackendToolsSettingsBundle\Section\StandardSection;
use Modera\MjrIntegrationBundle\Icon\Glyph;
use Modera\MjrIntegrationBundle\Icon\IconFontInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @copyright 2026 Modera Foundation
 */
#[CoversClass(StandardSection::class)]
final class StandardSectionTest extends TestCase
{
    protected function setUp(): void
    {
        $font = $this->createMock(IconFontInterface::class);
        $font->method('glyph')->willReturn('x1@SampleFont');
        Glyph::register($font, 'sample');
    }

    protected function tearDown(): void
    {
        Glyph::reset();
    }

    #[Test]
    #[DataProvider('iconProvider')]
    public function glyphAndIcon(?string $icon, ?string $glyph, ?string $prefixed): void
    {
        $section = new StandardSection('id', 'Name', 'Activity', $icon);

        $this->assertSame($glyph, $section->getGlyph());
        $this->assertSame($prefixed, $section->getIcon());
    }

    public static function iconProvider(): \Generator
    {
        yield 'ready glyph no font names' => ['x2@OtherFont', 'x2@OtherFont', null];
        yield 'font prefix' => ['sample:name', 'x1@SampleFont', 'sample:name'];
        yield 'none' => [null, null, null];
    }
}
