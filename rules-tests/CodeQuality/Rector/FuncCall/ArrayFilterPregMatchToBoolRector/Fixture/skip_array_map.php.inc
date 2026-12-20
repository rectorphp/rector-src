<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class SkipArrayMap
{
    public function run(array $names)
    {
        return array_map(fn (string $name): int|false => preg_match('#^a#', $name), $names);
    }
}
