<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item;

final class SkipPassedAsArgument
{
    public function flush($connection): void
    {
        $flushStaleEntries = function ($pipe) {
            $pipe->zremrangebyscore('tag:entries', 0, time());
        };

        if ($connection instanceof Item) {
            $flushStaleEntries($connection);
        } else {
            $connection->pipeline($flushStaleEntries);
        }
    }
}
