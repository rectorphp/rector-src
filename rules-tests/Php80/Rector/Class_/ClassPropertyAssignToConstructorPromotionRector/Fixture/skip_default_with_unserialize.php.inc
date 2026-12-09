<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

class SkipDefaultWithUnserialize
{
    public ?\stdClass $query = null;

    public function __construct(\stdClass $query)
    {
        $this->query = $query;
    }

    public function __unserialize(array $data): void
    {
    }
}
