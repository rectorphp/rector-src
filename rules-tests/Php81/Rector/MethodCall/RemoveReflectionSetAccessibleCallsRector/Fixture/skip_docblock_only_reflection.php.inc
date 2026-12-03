<?php

namespace Rector\Tests\Php81\Rector\MethodCall\RemoveReflectionSetAccessibleCallsRector\Fixture;

final class SkipDocblockOnlyReflection
{
    /**
     * @param \ReflectionProperty $reflectionProperty
     * @param \ReflectionMethod $reflectionMethod
     */
    public function run($reflectionProperty, $reflectionMethod): void
    {
        $reflectionProperty->setAccessible(true);
        $reflectionMethod->setAccessible(true);
    }
}
