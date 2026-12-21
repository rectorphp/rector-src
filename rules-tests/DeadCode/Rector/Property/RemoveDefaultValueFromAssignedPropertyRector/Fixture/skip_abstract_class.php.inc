<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

abstract class SkipAbstractClass
{
    private array $defaultTags = [];

    public function __construct(array $defaultTags = [])
    {
        $this->defaultTags = $defaultTags;
    }

    public function __destruct()
    {
        foreach ($this->defaultTags as $tag) {
            echo $tag;
        }
    }
}

// the constructor of the abstract class runs only if a child calls it
final class SkipAbstractClassChild extends SkipAbstractClass
{
    public function __construct()
    {
    }
}
