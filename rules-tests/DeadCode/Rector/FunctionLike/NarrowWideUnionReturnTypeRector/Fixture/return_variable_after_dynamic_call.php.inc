<?php

namespace Rector\Tests\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector\Fixture;

final class ReturnVariableAfterDynamicCall
{
    public function run(string $methodName): string|int
    {
        $value = 'text';
        $this->$methodName($value);

        return $value;
    }

    private function show(string $value): void
    {
        echo $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector\Fixture;

final class ReturnVariableAfterDynamicCall
{
    public function run(string $methodName): string
    {
        $value = 'text';
        $this->$methodName($value);

        return $value;
    }

    private function show(string $value): void
    {
        echo $value;
    }
}

?>
