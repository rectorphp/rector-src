<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanNot\NegatedAndsToPositiveOrsRector\Fixture;

final class SkipNanUnsafeComparison
{
    public function run(float $a, $b, $c)
    {
        $result = !($a > 20 && $b < $c);
    }
}

?>
