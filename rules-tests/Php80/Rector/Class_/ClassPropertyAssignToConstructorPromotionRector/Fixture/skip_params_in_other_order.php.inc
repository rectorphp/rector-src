<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipParamsInOtherOrder
{
    private string $name;

    private int $limit;

    public function __construct(int $limit, string $name)
    {
        $this->name = $name;
        $this->limit = $limit;
    }
}
