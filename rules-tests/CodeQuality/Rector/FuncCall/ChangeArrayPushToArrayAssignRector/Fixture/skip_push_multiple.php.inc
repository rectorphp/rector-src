<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ChangeArrayPushToArrayAssignRector\Fixture;

class SkipPushMultiple
{
    public function run()
    {
        $items = [];
        // keep comment
        array_push($items, $item, $item2, $item3);
    }
}

?>
