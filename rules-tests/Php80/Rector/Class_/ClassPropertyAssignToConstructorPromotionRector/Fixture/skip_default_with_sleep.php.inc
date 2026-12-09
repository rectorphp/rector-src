<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

class SkipDefaultWithSleep
{
    public ?\stdClass $query = null;

    public function __construct(\stdClass $query)
    {
        $this->query = $query;
    }

    public function __sleep(): array
    {
        return [];
    }
}
