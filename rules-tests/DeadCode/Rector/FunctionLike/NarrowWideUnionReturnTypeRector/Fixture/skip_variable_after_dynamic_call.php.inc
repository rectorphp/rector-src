<?php

namespace Rector\Tests\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector\Fixture;

final class SkipVariableAfterDynamicCall
{
    public function run(string $methodName): string|int
    {
        $value = 'text';
        $this->$methodName($value);

        return $value;
    }

    private function change(&$value): void
    {
        $value = 100;
    }
}
