<?php

namespace Rector\Tests\Php71\Rector\BinaryOp\BinaryOpBetweenNumberAndStringRector\Fixture;

class SkipFromTypedParam
{
    public function run(?int $id)
    {
        return $id !== null && $id !== 'null';
    }
}

?>
