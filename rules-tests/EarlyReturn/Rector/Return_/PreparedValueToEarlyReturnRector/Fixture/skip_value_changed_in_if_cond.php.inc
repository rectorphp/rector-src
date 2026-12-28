<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class SkipValueChangedInIfCond
{
    private int $position = 0;

    public function run(): ?int
    {
        $position = $this->position;
        if (! $this->next()) {
            $position = null;
        }

        return $position;
    }

    private function next(): bool
    {
        return ++$this->position < 10;
    }
}

?>
