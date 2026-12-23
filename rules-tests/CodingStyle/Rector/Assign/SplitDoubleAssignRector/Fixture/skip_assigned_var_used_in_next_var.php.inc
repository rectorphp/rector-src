<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class SkipAssignedVarUsedInNextVar
{
    public function append(\stdClass $last, \stdClass $item)
    {
        // the property of the previous $last is set, not of the new one
        $last = $last->next = $item;

        return $last;
    }

    public function appendAndKeep(\stdClass $last, \stdClass $item)
    {
        $last = $current = $last->next = $item;

        return [$last, $current];
    }
}
