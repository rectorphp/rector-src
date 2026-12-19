<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanNot\NegatedAndsToPositiveOrsRector\Fixture;

final class SkipLessReadable
{
    public function run(bool $a, bool $b, bool $c, object $node, int $number, float $float)
    {
        $plain = !($a && $b);
        $instances = !($node instanceof \stdClass && $node instanceof \DateTime);
        $nested = !(($a || $b) && $number > 5);
        $oneUnsafe = !($number > 5 && $float > 5);
        $assigned = !(($value = $this->value()) && $number > 5);
    }

    private function value(): ?string
    {
        return null;
    }
}
