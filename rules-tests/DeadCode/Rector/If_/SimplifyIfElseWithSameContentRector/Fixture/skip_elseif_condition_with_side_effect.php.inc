<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class SkipElseIfConditionWithSideEffect
{
    public function run(bool $isDraft)
    {
        if ($isDraft) {
            return 'ok';
        } elseif ($this->save()) {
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
