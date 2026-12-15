<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipClosureCalledWithUnknownValue
{
    public function run($factory): void
    {
        $assert = function ($users) {
            return $users['first'];
        };

        $assert($factory->create());
    }
}
