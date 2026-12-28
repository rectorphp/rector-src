<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipReferencedByProperty
{
    private bool $flag = false;

    public function run(): string
    {
        $isValid = true;
        $this->flag = &$isValid;
        $this->change();

        if ($isValid) {
            return 'yes';
        }

        return 'no';
    }

    private function change(): void
    {
        $this->flag = false;
    }
}
