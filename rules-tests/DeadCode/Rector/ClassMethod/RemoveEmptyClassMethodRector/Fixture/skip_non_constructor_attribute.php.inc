<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

#[\Attribute()]
final class SkipNonConstructorAttribute
{
    /**
     * @param class-string $className
     */
    public function run(string $className)
    {
    }
}
