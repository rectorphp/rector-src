<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class SkipPregMatchAll
{
    public function run(array $names)
    {
        return array_filter($names, fn (string $name): int|false => preg_match_all('#a#', $name));
    }
}
