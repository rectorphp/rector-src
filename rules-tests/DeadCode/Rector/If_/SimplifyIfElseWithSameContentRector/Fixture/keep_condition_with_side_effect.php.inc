<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class KeepConditionWithSideEffect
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

    public function increment()
    {
        if (++$this->attempts > 3) {
            return 'ok';
        } else {
            return 'ok';
        }
    }

    public function emptyBranches()
    {
        if ($this->save()) {
        } else {
        }
    }

    private function save(): bool
    {
        return file_put_contents('data.txt', 'content') !== false;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class KeepConditionWithSideEffect
{
    private int $attempts = 0;

    public function methodCall()
    {
        $this->save();
        return true;
    }

    public function increment()
    {
        ++$this->attempts > 3;
        return 'ok';
    }

    public function emptyBranches()
    {
        $this->save();
    }

    private function save(): bool
    {
        return file_put_contents('data.txt', 'content') !== false;
    }
}

?>
