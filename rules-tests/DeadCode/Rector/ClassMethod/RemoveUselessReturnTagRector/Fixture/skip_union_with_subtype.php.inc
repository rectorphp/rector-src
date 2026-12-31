<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source\SomeChild;
use Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source\SomeParent;

final class SkipUnionWithSubtype
{
    /**
     * @return SomeParent|SomeChild
     */
    public function get(): SomeParent
    {
        return new SomeChild();
    }
}
