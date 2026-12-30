<?php

declare(strict_types=1);

namespace Rector\Tests\Configuration;

use Rector\ChangesReporting\Output\ConsoleOutputFormatter;
use Rector\Configuration\ConfigurationFactory;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\FileSystem\FilesFinder;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\ValueObject\Configuration;
use stdClass;

final class ConfigurationFactoryTest extends AbstractLazyTestCase
{
    protected function tearDown(): void
    {
        SimpleParameterProvider::setParameter(Option::IS_RUN_NARROWED, false);
        SimpleParameterProvider::setParameter(Option::SOURCE, []);
        SimpleParameterProvider::setParameter(Option::PATHS, []);
        SimpleParameterProvider::setParameter(Option::RULE_CONFIGURATIONS, []);
    }

    public function test(): void
    {
        $configurationFactory = $this->make(ConfigurationFactory::class);
        $configuration = $configurationFactory->createForTests([
            __DIR__ . '/../../tests-paths/path/*/some_directory/*',
            __DIR__ . '/../../tests-paths/path/NoExtensionFile',
        ]);

        $filesFinder = $this->make(FilesFinder::class);

        $filePaths = $filesFinder->findInDirectoriesAndFiles($configuration->getPaths());
        $this->assertCount(3, $filePaths);

        $firstFilePath = $filePaths[0];
        $secondFilePath = $filePaths[1];
        $thirdFilePath = $filePaths[2];

        $this->assertSame(
            realpath(__DIR__ . '/../../tests-paths/path/wildcard-nested/some_directory/AnotherFile.php'),
            realpath($firstFilePath)
        );

        $this->assertSame(
            realpath(__DIR__ . '/../../tests-paths/path/wildcard-next/some_directory/YetAnotherFile.php'),
            realpath($secondFilePath),
        );

        $this->assertSame(
            realpath(__DIR__ . '/../../tests-paths/path/NoExtensionFile'),
            realpath($thirdFilePath),
        );
    }

    public function testPublishesCommandLinePathsAsSourceParameter(): void
    {
        SimpleParameterProvider::setParameter(Option::PATHS, [__DIR__ . '/config']);

        $this->createConfiguration([__DIR__ . '/Source']);

        $this->assertSame(
            [__DIR__ . '/Source'],
            SimpleParameterProvider::provideArrayParameter(Option::SOURCE)
        );
    }

    public function testPublishesConfiguredPathsAsSourceParameterWhenNoneGivenOnTheCommandLine(): void
    {
        SimpleParameterProvider::setParameter(Option::PATHS, [__DIR__ . '/config']);

        $this->createConfiguration([]);

        $this->assertSame(
            [__DIR__ . '/config'],
            SimpleParameterProvider::provideArrayParameter(Option::SOURCE)
        );
    }

    public function testSourceParameterIsOutsideTheCacheInvalidationHash(): void
    {
        // The processed paths change per invocation. Were they hashed, running Rector on a
        // single file and then on the whole project would drop the cache each time.
        SimpleParameterProvider::setParameter(Option::SOURCE, ['src']);
        $hashForOnePath = SimpleParameterProvider::hashForCacheInvalidation();

        SimpleParameterProvider::setParameter(Option::SOURCE, ['tests', 'src/Some/Other.php']);

        $this->assertSame($hashForOnePath, SimpleParameterProvider::hashForCacheInvalidation());
    }

    public function testObjectPropertyOrderIsOutsideTheCacheInvalidationHash(): void
    {
        // PHPStan Turbo workers declare e.g. MixedType properties in another order than the main process,
        // the same configured value must hash alike in both
        $firstOrder = new stdClass();
        $firstOrder->isExplicitMixed = false;
        $firstOrder->subtractedType = null;

        SimpleParameterProvider::setParameter(Option::RULE_CONFIGURATIONS, [
            'SomeRector' => [$firstOrder],
        ]);
        $firstOrderHash = SimpleParameterProvider::hashForCacheInvalidation();

        $secondOrder = new stdClass();
        $secondOrder->subtractedType = null;
        $secondOrder->isExplicitMixed = false;

        SimpleParameterProvider::setParameter(Option::RULE_CONFIGURATIONS, [
            'SomeRector' => [$secondOrder],
        ]);

        $this->assertSame($firstOrderHash, SimpleParameterProvider::hashForCacheInvalidation());

        $secondOrder->isExplicitMixed = true;
        $this->assertNotSame($firstOrderHash, SimpleParameterProvider::hashForCacheInvalidation());
    }

    public function testObjectsSharedInConfigurationAreHashedOnce(): void
    {
        // every level doubles the number of paths to the first object, so walking all of them would never finish
        $sharedObject = new stdClass();
        $sharedObject->name = 'first';
        $rootObject = $sharedObject;
        for ($i = 0; $i < 50; ++$i) {
            $parentObject = new stdClass();
            $parentObject->left = $rootObject;
            $parentObject->right = $rootObject;
            $rootObject = $parentObject;
        }

        SimpleParameterProvider::setParameter(Option::RULE_CONFIGURATIONS, [
            'SomeRector' => [$rootObject],
        ]);
        $originalHash = SimpleParameterProvider::hashForCacheInvalidation();
        $this->assertSame($originalHash, SimpleParameterProvider::hashForCacheInvalidation());

        $sharedObject->name = 'second';
        $this->assertNotSame($originalHash, SimpleParameterProvider::hashForCacheInvalidation());
    }

    public function testRepeatedObjectsOfSameClassAreToldApartInHash(): void
    {
        $firstObject = new stdClass();
        $firstObject->name = 'first';

        $secondObject = new stdClass();
        $secondObject->name = 'second';

        SimpleParameterProvider::setParameter(Option::RULE_CONFIGURATIONS, [
            'SomeRector' => [$firstObject, $secondObject, $firstObject],
        ]);
        $firstRepeatedHash = SimpleParameterProvider::hashForCacheInvalidation();

        SimpleParameterProvider::setParameter(Option::RULE_CONFIGURATIONS, [
            'SomeRector' => [$firstObject, $secondObject, $secondObject],
        ]);

        $this->assertNotSame($firstRepeatedHash, SimpleParameterProvider::hashForCacheInvalidation());
    }

    /**
     * @param string[] $paths
     */
    private function createConfiguration(array $paths): Configuration
    {
        return $this->make(ConfigurationFactory::class)
            ->create(
                $paths,
                false,
                false,
                false,
                false,
                ConsoleOutputFormatter::NAME,
                [],
                false,
                false,
                null,
                null,
                false,
                null,
                '',
                '',
                null,
            );
    }
}
