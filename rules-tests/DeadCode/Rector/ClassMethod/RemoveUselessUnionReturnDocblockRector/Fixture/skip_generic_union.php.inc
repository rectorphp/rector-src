<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessUnionReturnDocblockRector\Fixture;

final class SkipGenericUnion
{
    /**
     * @return \ReflectionClass<covariant object>|\ReflectionFunction
     */
    public function run(): \ReflectionClass|\ReflectionFunction
    {
    }

    /**
     * @return \ReflectionClass<covariant object>|null
     */
    public function runNullable(): ?\ReflectionClass
    {
    }
}
