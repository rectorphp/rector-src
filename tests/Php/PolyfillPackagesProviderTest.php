<?php

declare(strict_types=1);

namespace Rector\Tests\Php;

use PHPUnit\Framework\TestCase;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Php\PolyfillPackagesProvider;
use Rector\ValueObject\PolyfillPackage;
use ReflectionProperty;

final class PolyfillPackagesProviderTest extends TestCase
{
    private string $originalWorkingDirectory;

    /**
     * @var array<string, mixed>
     */
    private array $originalParameters = [];

    protected function setUp(): void
    {
        $this->originalWorkingDirectory = (string) getcwd();

        // the parameter wins over composer.json, and other tests set it in the same process
        $reflectionProperty = new ReflectionProperty(SimpleParameterProvider::class, 'parameters');
        $this->originalParameters = $reflectionProperty->getValue();

        $parameters = $this->originalParameters;
        unset($parameters[Option::POLYFILL_PACKAGES]);
        $reflectionProperty->setValue(null, $parameters);
    }

    protected function tearDown(): void
    {
        chdir($this->originalWorkingDirectory);

        new ReflectionProperty(SimpleParameterProvider::class, 'parameters')
            ->setValue(null, $this->originalParameters);
    }

    public function testPolyfillsAreReadFromProjectComposerJson(): void
    {
        chdir(__DIR__ . '/Source/project_with_polyfill');

        $this->assertContains(PolyfillPackage::PHP_80, new PolyfillPackagesProvider()->provide());
    }

    public function testMissingComposerJson(): void
    {
        chdir(__DIR__ . '/Source');

        $this->assertSame([], new PolyfillPackagesProvider()->provide());
    }
}
