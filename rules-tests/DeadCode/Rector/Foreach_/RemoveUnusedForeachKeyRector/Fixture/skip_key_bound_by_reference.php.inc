<?php

namespace Rector\Tests\DeadCode\Rector\Foreach_\RemoveUnusedForeachKeyRector\Fixture;

final class SkipKeyBoundByReference
{
    public function closureUse(array $items)
    {
        $line = 0;
        $report = function () use (&$line) {
            echo $line;
        };

        foreach ($items as $line => $item) {
            $report();
        }
    }

    public function param(array $items, &$lastKey)
    {
        foreach ($items as $lastKey => $item) {
            echo $item;
        }
    }

    public function assignReference(array $items)
    {
        $this->position = &$key;

        foreach ($items as $key => $item) {
            $this->print($item);
        }
    }

    public function globalVariable(array $items)
    {
        global $current;

        foreach ($items as $current => $item) {
            print_current();
        }
    }

    public function staticVariable(array $items)
    {
        static $last;

        foreach ($items as $last => $item) {
            echo $item;
        }
    }
}
