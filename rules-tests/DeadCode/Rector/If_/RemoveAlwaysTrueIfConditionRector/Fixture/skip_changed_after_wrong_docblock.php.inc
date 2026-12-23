<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipChangedAfterWrongDocblock
{
    public function run(array $items): void
    {
        $isFound = false;
        foreach ($items as $item) {
            if (! $isFound) {
                echo 'nothing found before ' . $item;
            }

            if ($this->findError($item)) {
                continue;
            }

            $isFound = true;
        }
    }

    public function runInWhile(\stdClass $node): void
    {
        $isGoingUp = false;
        while ($node) {
            if (! $isGoingUp && $next = $this->getLastChild($node)) {
                $node = $next;
                continue;
            }

            $node = $node->parent;
            $isGoingUp = true;
        }
    }

    /**
     * @return \Exception
     */
    private function findError($item)
    {
        return $item === 'invalid' ? new \Exception() : null;
    }

    /**
     * @return \stdClass
     */
    private function getLastChild(\stdClass $node)
    {
        return $node->lastChild ?? null;
    }
}
