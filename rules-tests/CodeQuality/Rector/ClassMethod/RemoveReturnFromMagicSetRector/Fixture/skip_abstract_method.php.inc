<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

abstract class SkipAbstractMethod
{
    /**
     * @return $this
     */
    abstract public function __set(string $name, mixed $value);
}
