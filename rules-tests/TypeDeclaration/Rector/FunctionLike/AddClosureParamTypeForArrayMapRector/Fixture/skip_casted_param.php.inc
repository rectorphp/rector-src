<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeForArrayMapRector\Fixture;

final class SkipCastedParam
{
    /**
     * @param array<string, bool> $sections
     */
    public function run(array $sections)
    {
        return array_map(function ($enabled): bool {
            return (bool) $enabled;
        }, $sections);
    }
}
