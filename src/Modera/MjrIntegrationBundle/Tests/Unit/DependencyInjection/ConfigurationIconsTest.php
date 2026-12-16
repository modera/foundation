<?php

declare(strict_types=1);

namespace Modera\MjrIntegrationBundle\Tests\Unit\DependencyInjection;

use Modera\MjrIntegrationBundle\DependencyInjection\Configuration;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Processor;

/**
 * @copyright 2026 Modera Foundation
 */
#[CoversClass(Configuration::class)]
final class ConfigurationIconsTest extends TestCase
{
    #[Test]
    public function strictByDefault(): void
    {
        $config = (new Processor())->processConfiguration(new Configuration(), []);

        $this->assertSame(['prefix_of_bare_names' => null], $config['icons']);
    }

    #[Test]
    public function bareNamesByProject(): void
    {
        $config = (new Processor())->processConfiguration(new Configuration(), [[
            'icons' => ['prefix_of_bare_names' => 'fa'],
        ]]);

        $this->assertSame(['prefix_of_bare_names' => 'fa'], $config['icons']);
    }
}
