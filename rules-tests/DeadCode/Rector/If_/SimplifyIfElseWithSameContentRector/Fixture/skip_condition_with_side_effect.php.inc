<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class SkipConditionWithSideEffect
{
    private int $attempts = 0;

    public function methodCall()
    {
        if ($this->save()) {
            return true;
        } else {
            return true;
        }
    }

    public function elseIf(bool $isDraft)
    {
        if ($isDraft) {
            return 'ok';
        } elseif ($this->save()) {
            return 'ok';
        } else {
            return 'ok';
        }
    }

    public function increment()
    {
        if (++$this->attempts > 3) {
            return 'ok';
        } else {
            return 'ok';
        }
    }

    private function save(): bool
    {
        return file_put_contents('data.txt', 'content') !== false;
    }
}
