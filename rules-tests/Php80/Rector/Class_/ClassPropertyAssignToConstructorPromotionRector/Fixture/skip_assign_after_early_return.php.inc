<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipAssignAfterEarlyReturn
{
    private string $name = 'default';

    public function __construct(string $name, bool $skip)
    {
        if ($skip) {
            return;
        }

        $this->name = $name;
    }
}
