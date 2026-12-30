<?php

declare(strict_types=1);

namespace Rector\Tests\Testing\SharedContainer;

use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Reflection\ReflectionProviderStaticAccessor;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;

final class SharedContainerTest extends AbstractLazyTestCase
{
    public function testStaticReflectionProviderOfOtherContainerDoesNotLeak(): void
    {
        $this->make(ReflectionProvider::class);

        // some test classes create their own container
        new LazyContainerFactory()
            ->create()
            ->make(ReflectionProvider::class);

        // called before the next test class
        self::setUpBeforeClass();

        $this->assertSame($this->make(ReflectionProvider::class), ReflectionProviderStaticAccessor::getInstance());
    }

    public function testSharedContainerIsKeptWithoutOtherContainer(): void
    {
        $reflectionProvider = $this->make(ReflectionProvider::class);

        self::setUpBeforeClass();

        $this->assertSame($reflectionProvider, $this->make(ReflectionProvider::class));
    }
}
