<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class SkipLoopVariableUsedNext
{
    public function firstNonSpace(string $text)
    {
        for ($i = 0; isset($text[$i]) && $text[$i] === ' '; ++$i) {
        }

        return substr($text, $i);
    }

    public function lastValue(array $pricesByDate)
    {
        foreach ($pricesByDate as $price) {
        }

        return $price ?? null;
    }

    public function lastKey(array $pricesByDate)
    {
        foreach ($pricesByDate as $date => $price) {
        }

        return $date;
    }

    public function destructured(array $items)
    {
        foreach ($items as [$id, $name]) {
        }

        return $name;
    }
}
