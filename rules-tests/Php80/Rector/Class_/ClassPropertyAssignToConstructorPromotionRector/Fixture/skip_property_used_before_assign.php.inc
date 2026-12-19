<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipPropertyReadBeforeAssign
{
    private string $name = 'default';

    public function __construct(string $name)
    {
        echo $this->name;

        $this->name = $name;
    }
}

final class SkipPropertyWrittenBeforeAssign
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = 'default';
        $this->name = $name;
    }
}
