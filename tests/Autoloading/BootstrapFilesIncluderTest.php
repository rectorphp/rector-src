<?php

declare(strict_types=1);

namespace Rector\Tests\Autoloading;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Rector\Autoloading\BootstrapFilesIncluder;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\NodeTypeResolver\DependencyInjection\PHPStanServicesFactory;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\Tests\Autoloading\Source\ContainerCollector;

final class BootstrapFilesIncluderTest extends AbstractLazyTestCase
{
    #[DoesNotPerformAssertions]
    public function test(): void
    {
        $bootstrapFilesIncluder = $this->make(BootstrapFilesIncluder::class);
        $bootstrapFilesIncluder->includeBootstrapFiles($this->getContainer()->get(PHPStanServicesFactory::class)->getContainer());
    }

    public function testBootstrapFileHasAccessToPHPStanContainer(): void
    {
        // building the container sets default parameters, so it has to come first
        $container = $this->make(PHPStanServicesFactory::class)->getContainer();

        $originalBootstrapFiles = SimpleParameterProvider::provideArrayParameter(Option::BOOTSTRAP_FILES);
        SimpleParameterProvider::setParameter(Option::BOOTSTRAP_FILES, [__DIR__ . '/Source/bootstrap.php']);

        try {
            $this->make(BootstrapFilesIncluder::class)->includeBootstrapFiles($container);
        } finally {
            SimpleParameterProvider::setParameter(Option::BOOTSTRAP_FILES, $originalBootstrapFiles);
        }

        $this->assertSame($container, ContainerCollector::$container);
    }
}
