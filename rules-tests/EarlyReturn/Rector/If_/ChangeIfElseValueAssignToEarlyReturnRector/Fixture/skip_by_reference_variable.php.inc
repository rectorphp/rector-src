<?php

namespace Rector\Tests\EarlyReturn\Rector\If_\ChangeIfElseValueAssignToEarlyReturnRector\Fixture;

final class SkipByReferenceVariable
{
    private array $items = [];

    public function param(bool $isFirst, &$value)
    {
        if ($isFirst) {
            $value = 'first';
        } else {
            $value = 'next';
        }

        return $value;
    }

    public function property(string $key, bool $isFirst)
    {
        $item = &$this->items[$key];

        if ($isFirst) {
            $item = 'first';
        } else {
            $item = 'next';
        }

        return $item;
    }
}
