<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

interface DynamicValidatorAwareInterface
{
}

abstract class SkipWithDynamicArrayCallableOnThisNarrowedToInterface
{
    public function run(string $method)
    {
        if ($this instanceof DynamicValidatorAwareInterface) {
            return [$this, $method];
        }

        return null;
    }

    private function validate(string $attribute, mixed $value): bool
    {
        return $value === true;
    }
}
