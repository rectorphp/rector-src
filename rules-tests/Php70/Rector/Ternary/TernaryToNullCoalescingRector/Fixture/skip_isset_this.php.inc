<?php

namespace Rector\Tests\Php70\Rector\Ternary\TernaryToNullCoalescingRector\Fixture;

final class SkipIssetThis
{
    public static function macro(): \Closure
    {
        // the closure may be called without an object, where $this ?? ... throws an Error
        return function () {
            return isset($this) ? $this : new self();
        };
    }

    public static function parenthesized(): \Closure
    {
        return function () {
            return isset($this) ? ($this) : new self();
        };
    }
}
