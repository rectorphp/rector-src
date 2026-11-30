<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\SimplifyTautologyTernaryRector\Fixture;

final class SkipFloatArray
{
    /**
     * @param list<float> $values
     * @return list<float>
     */
    public function run(array $values): array
    {
        return $values === [0.0] ? [0.0] : $values;
    }
}
