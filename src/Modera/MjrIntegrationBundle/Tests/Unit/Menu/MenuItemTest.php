<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Tests\Unit\Menu;

use Modera\MjrIntegrationBundle\Icon\Glyph;
use Modera\MjrIntegrationBundle\Icon\IconFontInterface;
use Modera\MjrIntegrationBundle\Menu\MenuItem;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @copyright 2026 Modera Foundation
 */
#[CoversClass(MenuItem::class)]
final class MenuItemTest extends TestCase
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
        $item = new MenuItem('Label', 'Controller', 'id', [], $icon);

        $this->assertSame($glyph, $item->getGlyph());
        $this->assertSame($prefixed, $item->getIcon());
    }

    public static function iconProvider(): \Generator
    {
        yield 'ready glyph no font names' => ['x2@OtherFont', 'x2@OtherFont', null];
        yield 'font prefix' => ['sample:name', 'x1@SampleFont', 'sample:name'];
        yield 'none' => [null, null, null];
    }
}
