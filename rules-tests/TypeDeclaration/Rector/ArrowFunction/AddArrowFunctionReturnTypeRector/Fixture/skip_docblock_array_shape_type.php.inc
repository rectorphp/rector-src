<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

class SkipDocblockArrayShapeType
{
    /**
     * @param array<int, array{bar: int}> $values
     */
    private function foo(array $values): void
    {
        $bars = array_map(fn($value) => $value['bar'], $values);
    }
}
