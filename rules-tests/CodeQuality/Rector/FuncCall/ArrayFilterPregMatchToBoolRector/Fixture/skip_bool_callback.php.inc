<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class SkipBoolCallback
{
    public function run(array $names)
    {
        return array_filter($names, fn (string $name): bool => preg_match('#^a#', $name) === 1);
    }
}
