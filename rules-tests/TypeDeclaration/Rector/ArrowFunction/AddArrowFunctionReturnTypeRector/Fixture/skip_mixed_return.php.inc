<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class SkipMixedReturn
{
    public function run(array $items)
    {
        return array_map(fn ($item) => $this->process($item), $items);
    }

    private function process($item): mixed
    {
        return $item;
    }
}
