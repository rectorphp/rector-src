<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveUnreachableStatementRector\Fixture;

final class SkipYieldInGenerator
{
    public function emptyGenerator(): \Generator
    {
        return;
        yield;
    }

    public function yieldFrom(): iterable
    {
        throw new \LogicException('Not supported');

        yield from [];
    }

    public function nested(): iterable
    {
        return;

        if (mt_rand(0, 1)) {
            $value = yield 1;
        }
    }
}
