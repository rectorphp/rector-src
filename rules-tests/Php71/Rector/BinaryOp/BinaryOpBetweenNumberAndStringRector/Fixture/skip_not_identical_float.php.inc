<?php

namespace Rector\Tests\Php71\Rector\BinaryOp\BinaryOpBetweenNumberAndStringRector\Fixture;

class SkipNotIdenticalFloat
{
    function foo(): ?float
    {
        return 0;
    }

    public function run()
    {
        $data = $this->foo();
        if (! is_null($data)) {
            var_dump($data !== '');
        }
    }
}

?>
