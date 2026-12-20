<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

/**
 * @return int<2, 36>
 */
function skipDocblockRangeOfCallBase(): int
{
    return (int) $_GET['base'];
}

final class SkipDocblockRangeOfCall
{
    public function methodCall(int $number)
    {
        if ($this->base() < 2 || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    public function staticCall(int $number)
    {
        if (self::staticBase() < 2 || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    public function funcCall(int $number)
    {
        if (skipDocblockRangeOfCallBase() < 2 || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @param non-empty-string $name
     */
    public function nativeFuncCall(string $name, int $number)
    {
        if (strlen($name) === 0 || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @return int<2, 36>
     */
    private function base(): int
    {
        return (int) $_GET['base'];
    }

    /**
     * @return int<2, 36>
     */
    private static function staticBase(): int
    {
        return (int) $_GET['base'];
    }
}
