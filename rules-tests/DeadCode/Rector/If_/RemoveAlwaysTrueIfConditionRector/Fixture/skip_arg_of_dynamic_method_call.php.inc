<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipArgOfDynamicMethodCall
{
    public function visit(object $node, string $methodName): void
    {
        $visitDeeper = true;
        $this->$methodName($node, $visitDeeper);

        if ($visitDeeper) {
            echo 'deeper';
        }

        if ($visitDeeper && $node instanceof \Countable) {
            echo count($node);
        }
    }

    private function visitItem(object $node, bool &$visitDeeper): void
    {
        $visitDeeper = false;
    }
}
