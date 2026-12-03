<?php

namespace Rector\Tests\Php70\Rector\FuncCall\RandomFunctionRector\Fixture;

/**
 * @param 20 $min
 * @param 10 $max
 */
function skipDocblockOnlyConstantBounds($min, $max)
{
    rand($min, $max);
}

?>
