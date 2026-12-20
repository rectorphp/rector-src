<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

interface ValidatorAwareInterface
{
}

abstract class SkipWithArrayCallableOnThisNarrowedToInterface
{
    public function run()
    {
        if ($this instanceof ValidatorAwareInterface) {
            return [$this, 'validate'];
        }

        return null;
    }

    private function validate(string $attribute, mixed $value): bool
    {
        return $value === true;
    }
}
