<?php

namespace Rector\Tests\Php74\Rector\Assign\NullCoalescingOperatorRector\Fixture;

final class SkipTernaryKeepingAnotherExpr
{
    public function run($value, $other)
    {
        $value = $other === null ? $value : $other;
        $value = $value === null ? $value : 'null';
        $value = $value !== null ? 'null' : $value;
        $value = isset($value, $other) ? $value : 'null';
        $value = $value ?: 'null';
    }
}
