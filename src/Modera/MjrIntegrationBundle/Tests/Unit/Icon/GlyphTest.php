<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Tests\Unit\Icon;

use Modera\MjrIntegrationBundle\Icon\Glyph;
use Modera\MjrIntegrationBundle\Icon\IconFontInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @copyright 2026 Modera Foundation
 */
#[CoversClass(Glyph::class)]
final class GlyphTest extends TestCase
{
    protected function setUp(): void
    {
        $fontAwesome = $this->createMock(IconFontInterface::class);
        $fontAwesome->method('glyph')->willReturnCallback(
            static fn (string $name, string $prefix): string => $prefix.'-'.$name.'@FontAwesome',
        );
        $fontAwesome->method('icon')->willReturnCallback(
            static fn (string $glyph): ?string => 'x3@FontAwesome' === $glyph ? 'fas:sample' : null,
        );

        $other = $this->createMock(IconFontInterface::class);
        $other->method('glyph')->willReturnCallback(
            static fn (string $name): ?string => 'known' === $name ? 'x1@OtherFont' : null,
        );
        $other->method('icon')->willReturnCallback(
            static fn (string $glyph): ?string => 'x1@OtherFont' === $glyph ? 'other:known' : null,
        );

        Glyph::register($fontAwesome, 'fa', 'fas');
        Glyph::register($other, 'other');
    }

    protected function tearDown(): void
    {
        Glyph::reset();
    }

    #[Test]
    #[DataProvider('resolveProvider')]
    public function resolvesEachForm(?string $icon, ?string $glyph): void
    {
        $this->assertSame($glyph, Glyph::resolve($icon));
    }

    public static function resolveProvider(): \Generator
    {
        yield 'ready glyph as is' => ['x2@SomeFont', 'x2@SomeFont'];
        yield 'font prefix' => ['other:known', 'x1@OtherFont'];
        yield 'name the font lacks' => ['other:missing', null];
        yield 'style prefix' => ['fas:sample', 'fas-sample@FontAwesome'];
        yield 'bare name is no icon' => ['sample', null];
        yield 'unknown prefix' => ['nope:sample', null];
        yield 'empty' => ['', null];
        yield 'none' => [null, null];
    }

    #[Test]
    #[DataProvider('iconProvider')]
    public function iconAsPrefixedName(?string $icon, ?string $prefixed): void
    {
        $this->assertSame($prefixed, Glyph::icon($icon));
    }

    public static function iconProvider(): \Generator
    {
        yield 'prefixed as is' => ['other:known', 'other:known'];
        yield 'unknown prefix' => ['nope:sample', null];
        yield 'bare name is no icon' => ['sample', null];
        yield 'glyph of one font' => ['x1@OtherFont', 'other:known'];
        yield 'glyph of another font' => ['x3@FontAwesome', 'fas:sample'];
        yield 'glyph no font knows' => ['x9@NoFont', null];
        yield 'empty' => ['', null];
        yield 'none' => [null, null];
    }

    #[Test]
    #[DataProvider('bareNameProvider')]
    public function bareNamesWithProjectPrefix(string $icon, string $glyph, string $prefixed): void
    {
        Glyph::configure('fa');

        $this->assertSame($glyph, Glyph::resolve($icon));
        $this->assertSame($prefixed, Glyph::icon($icon));
    }

    public static function bareNameProvider(): \Generator
    {
        yield 'bare name' => ['sample', 'fa-sample@FontAwesome', 'fa:sample'];
        yield 'prefixed one unchanged' => ['other:known', 'x1@OtherFont', 'other:known'];
    }

    #[Test]
    public function builtInFontAwesomeAfterReset(): void
    {
        Glyph::reset();

        $this->assertNull(Glyph::resolve('other:known'));
        $this->assertSame('x2@SomeFont', Glyph::resolve('x2@SomeFont'));
    }
}
