<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\ClosureFromCallableToFirstClassCallableRector\Fixture;

use Closure;

/**
 * @param \stdClass $obj
 */
function skipDocblockOnlyObject($obj)
{
    return Closure::fromCallable([$obj, 'method']);
}
