<?php

declare(strict_types=1);

namespace Rector\Tests\Bootstrap;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Rector\Bootstrap\RectorConfigsResolver;

final class RectorConfigsResolverTest extends TestCase
{
    private string $originalWorkingDirectory;

    /**
     * @var array<int, mixed>
     */
    private array $originalArgv = [];

    protected function setUp(): void
    {
        $this->originalWorkingDirectory = (string) getcwd();
        $this->originalArgv = $_SERVER['argv'];
    }

    protected function tearDown(): void
    {
        chdir($this->originalWorkingDirectory);
        $_SERVER['argv'] = $this->originalArgv;
    }

    /**
     * @param string[] $options
     */
    #[DataProvider('provideData')]
    public function test(string $projectName, array $options, ?string $expectedConfigFile): void
    {
        $projectDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'Source' . DIRECTORY_SEPARATOR . $projectName;
        chdir($projectDirectory);
        $_SERVER['argv'] = ['bin/rector', 'process', ...$options];

        $bootstrapConfigs = new RectorConfigsResolver()
            ->provide();

        $this->assertSame(
            $expectedConfigFile === null ? null : $projectDirectory . DIRECTORY_SEPARATOR . $expectedConfigFile,
            $bootstrapConfigs->getMainConfigFile()
        );
    }

    /**
     * @return Iterator<string, array{string, string[], string|null}>
     */
    public static function provideData(): Iterator
    {
        yield 'rector.php wins over rector.dist.php' => ['both_configs', [], 'rector.php'];
        yield 'fallback to rector.dist.php' => ['dist_config', [], 'rector.dist.php'];
        yield 'no config' => ['no_config', [], null];
        yield 'long option' => ['both_configs', ['--config', 'custom.php'], 'custom.php'];
        yield 'short option' => ['both_configs', ['-c', 'custom.php'], 'custom.php'];
    }
}
