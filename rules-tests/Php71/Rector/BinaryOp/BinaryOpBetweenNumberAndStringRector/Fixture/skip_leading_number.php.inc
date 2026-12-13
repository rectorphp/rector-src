<?php

namespace Rector\Tests\Php71\Rector\BinaryOp\BinaryOpBetweenNumberAndStringRector\Fixture;

final class SkipLeadingNumber
{
    public function run()
    {
        $width = '100px';
        $total = $width + 20;

        return $total + '1.5em';
    }
}
