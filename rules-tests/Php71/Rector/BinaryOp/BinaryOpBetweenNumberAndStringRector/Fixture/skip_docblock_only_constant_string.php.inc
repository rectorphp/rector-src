<?php

namespace Rector\Tests\Php71\Rector\BinaryOp\BinaryOpBetweenNumberAndStringRector\Fixture;

final class SkipDocblockOnlyConstantString
{
    public function run(int $number)
    {
        $value = $this->resolve();

        return $number * $value;
    }

    /**
     * @return 'abc'
     */
    private function resolve(): string
    {
        return '123';
    }
}
