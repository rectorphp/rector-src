<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\SimplifyBoolIdenticalTrueRector\Fixture;

final class SkipDocblockItemOfNonEmptyArray
{
    public function run(): bool
    {
        $flags = $this->getFlags();
        if ($flags === []) {
            return false;
        }

        return $flags[0] === true;
    }

    /**
     * @return array<bool>
     */
    private function getFlags(): array
    {
        return ['yes'];
    }
}
