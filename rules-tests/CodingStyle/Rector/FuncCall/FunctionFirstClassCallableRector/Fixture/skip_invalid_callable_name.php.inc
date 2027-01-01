<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\FunctionFirstClassCallableRector\Fixture;

final class SkipInvalidCallableName
{
    public function run(array $items)
    {
        array_map('SomeClass::', $items);
        array_map('::method', $items);
        array_map('SomeClass::method::other', $items);
        array_map('not valid', $items);
        array_map("trim\n", $items);

        return array_map('', $items);
    }
}
