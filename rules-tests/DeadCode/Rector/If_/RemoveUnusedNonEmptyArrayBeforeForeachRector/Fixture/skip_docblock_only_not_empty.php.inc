<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveUnusedNonEmptyArrayBeforeForeachRector\Fixture;

class SkipDocblockOnlyNotEmpty
{
    /**
     * @var array
     */
    private $values;

    public function run()
    {
        if (!empty($this->values)) {
            foreach ($this->values as $value) {
                echo $value;
            }
        }
    }
}
