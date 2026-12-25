<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class SkipClosureReturn
{
    public function __set(string $name, mixed $value)
    {
        $this->data[$name] = function () use ($value) {
            return $value;
        };
    }
}
