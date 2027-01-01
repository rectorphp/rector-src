<?php

namespace Rector\Tests\EarlyReturn\Rector\If_\ChangeIfElseValueAssignToEarlyReturnRector\Fixture;

final class SkipGlobalVariable
{
    public function initOrder(object $postOrOrder)
    {
        global $theOrder;

        if ($postOrOrder instanceof Order) {
            $theOrder = $postOrOrder;
        } else {
            $theOrder = getOrder($postOrOrder->id);
        }

        return $theOrder;
    }
}
