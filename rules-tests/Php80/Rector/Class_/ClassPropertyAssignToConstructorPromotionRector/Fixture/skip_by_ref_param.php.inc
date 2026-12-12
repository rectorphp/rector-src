<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipByRefParam
{
    private array $data;

    public function __construct(array &$data)
    {
        $this->data = $data;
    }
}
