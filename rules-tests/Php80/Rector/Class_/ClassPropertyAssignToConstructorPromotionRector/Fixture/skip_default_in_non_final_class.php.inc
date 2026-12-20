<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

class SkipDefaultInNonFinalClass
{
    protected $prefix = '';

    public function __construct($prefix = '')
    {
        $this->prefix = $prefix;
    }
}
