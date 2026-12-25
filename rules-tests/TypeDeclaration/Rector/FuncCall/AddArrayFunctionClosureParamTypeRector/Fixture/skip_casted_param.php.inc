<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrayFunctionClosureParamTypeRector\Fixture;

final class SkipCastedParam
{
    /**
     * @param array<string, bool> $sections
     */
    public function run(array $sections)
    {
        return array_map(fn ($enabled): bool => (bool) $enabled, $sections);
    }
}
