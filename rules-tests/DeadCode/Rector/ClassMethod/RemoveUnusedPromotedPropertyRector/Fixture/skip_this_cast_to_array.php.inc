<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPromotedPropertyRector\Fixture;

final class SkipThisCastToArray
{
    public function __construct(private string $title)
    {
    }

    public function run()
    {
        return (array) $this;
    }
}
