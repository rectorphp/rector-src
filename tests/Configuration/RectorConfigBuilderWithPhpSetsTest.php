<?php

declare(strict_types=1);

namespace Rector\Tests\Configuration;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;
use Rector\Config\RectorConfig;
use Rector\Exception\Configuration\InvalidConfigurationException;

final class RectorConfigBuilderWithPhpSetsTest extends TestCase
{
    public function testPickMoreThanOneVersion(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessageIsOrContains('Pick only one version target in "withPhpSets()"');

        RectorConfig::configure()->withPhpSets(php81: true, php80: true);
    }

    #[DoesNotPerformAssertions]
    public function testPickOneVersion(): void
    {
        RectorConfig::configure()->withPhpSets(php81: true);
    }
}
