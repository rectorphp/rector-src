<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

class SkipPrivatePropertyOnNonFinalClass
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

// a child can skip parent::__construct()
final class SkipPrivatePropertyOnNonFinalClassChild extends SkipPrivatePropertyOnNonFinalClass
{
    public function __construct()
    {
    }
}
