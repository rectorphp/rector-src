<?php

namespace Rector\Tests\CodeQuality\Rector\Foreach_\ForeachToInArrayRector\Fixture;

final class SkipElseAndElseIf
{
    public function withElse(array $items)
    {
        foreach ($items as $item) {
            if ($item === 'something') {
                return true;
            } else {
                echo $item;
            }
        }

        return false;
    }

    public function withElseIf(array $items)
    {
        foreach ($items as $item) {
            if ($item === 'something') {
                return true;
            } elseif ($item === 'other') {
                return false;
            }
        }

        return false;
    }
}
