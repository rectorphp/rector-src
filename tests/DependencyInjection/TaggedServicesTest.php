<?php

declare(strict_types=1);

namespace Rector\Tests\DependencyInjection;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Contract\DependencyInjection\ResettableInterface;
use Rector\Contract\PhpParser\DecoratingNodeVisitorInterface;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use RectorLaravel\NodeVisitor\ArrayDimFetchContextNodeVisitor;
use RectorLaravel\NodeVisitor\ArrGetSkipNodeVisitor;
use RectorLaravel\NodeVisitor\RandomEnumContextNodeVisitor;
use RectorLaravel\NodeVisitor\RouteGroupNamespaceNodeVisitor;

final class TaggedServicesTest extends AbstractLazyTestCase
{
    /**
     * Registering the same class under the same tag twice makes every consumer of that tag
     * run it twice, e.g. each phpdoc node visitor traversing every doc node twice
     *
     * @param class-string $tagInterface
     */
    #[DataProvider('provideTagInterfaces')]
    public function testServiceIsTaggedOnce(string $tagInterface): void
    {
        $taggedServices = self::getContainer()->findByContract($tagInterface);

        $classNames = array_map(static fn (object $service): string => $service::class, $taggedServices);

        $this->assertSame(array_values(array_unique($classNames)), $classNames);
    }

    /**
     * @return Iterator<array{class-string}>
     */
    public static function provideTagInterfaces(): Iterator
    {
        yield [ResettableInterface::class];
        yield [DecoratingNodeVisitorInterface::class];
    }

    /**
     * Must not depend on extension-installer, as the project one can shadow the bundled one
     */
    public function testLaravelNodeVisitorsAreRegistered(): void
    {
        $decoratingNodeVisitors = self::getContainer()->findByContract(DecoratingNodeVisitorInterface::class);

        $classNames = array_map(static fn (object $service): string => $service::class, $decoratingNodeVisitors);

        $this->assertContains(ArrayDimFetchContextNodeVisitor::class, $classNames);
        $this->assertContains(ArrGetSkipNodeVisitor::class, $classNames);
        $this->assertContains(RandomEnumContextNodeVisitor::class, $classNames);
        $this->assertContains(RouteGroupNamespaceNodeVisitor::class, $classNames);
    }
}
