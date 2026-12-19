<?php

declare(strict_types=1);

namespace Rector\Tests\Caching;

use Nette\Utils\FileSystem;
use PHPUnit\Framework\TestCase;
use Rector\Caching\DefaultCacheDirectory;
use Rector\Exception\Cache\CachingException;

final class DefaultCacheDirectoryTest extends TestCase
{
    private string $rootDirectory;

    protected function setUp(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $this->markTestSkipped('Directory owner and permissions are POSIX-only');
        }

        $this->rootDirectory = sys_get_temp_dir() . '/' . uniqid('default_cache_directory_');
        mkdir($this->rootDirectory);
    }

    protected function tearDown(): void
    {
        if (isset($this->rootDirectory)) {
            FileSystem::delete($this->rootDirectory);
        }
    }

    public function testCreatesPrivateDirectory(): void
    {
        $directory = $this->rootDirectory . '/private';

        DefaultCacheDirectory::createPrivateDirectory($directory);
        // existing private directory is accepted
        DefaultCacheDirectory::createPrivateDirectory($directory);

        $this->assertSame(0o700, fileperms($directory) & 0o777);
    }

    public function testRefusesDirectoryWritableByOthers(): void
    {
        $directory = $this->rootDirectory . '/shared';
        mkdir($directory);
        chmod($directory, 0o777);

        $this->expectException(CachingException::class);
        DefaultCacheDirectory::createPrivateDirectory($directory);
    }

    public function testRefusesSymlink(): void
    {
        mkdir($this->rootDirectory . '/target', 0o700);
        symlink($this->rootDirectory . '/target', $this->rootDirectory . '/link');

        $this->expectException(CachingException::class);
        DefaultCacheDirectory::createPrivateDirectory($this->rootDirectory . '/link');
    }

    public function testRefusesDirectoryOwnedByAnotherUser(): void
    {
        if (fileowner('/usr') === fileowner($this->rootDirectory)) {
            $this->markTestSkipped('The current user owns "/usr"');
        }

        $this->expectException(CachingException::class);
        DefaultCacheDirectory::createPrivateDirectory('/usr');
    }

    public function testIgnoresCustomDirectory(): void
    {
        $customDirectory = $this->rootDirectory . '/custom';

        DefaultCacheDirectory::ensureIsPrivate($customDirectory);

        $this->assertDirectoryDoesNotExist($customDirectory);
    }
}
