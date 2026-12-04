<?php

namespace Rector\Tests\Php52\Rector\Switch_\ContinueToBreakInSwitchRector\Fixture;

final class SkipDocblockOnlyConstantInt
{
    /**
     * @param 1 $level
     */
    public function run($value, $level)
    {
        foreach ([1, 2] as $item) {
            switch ($value) {
                case 1:
                    continue $level;
            }
        }
    }
}

?>
