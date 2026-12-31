<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveReturnTagIncompatibleWithNativeTypeRector\Fixture;

final class SkipStringNarrowing
{
    /**
     * @return literal-string
     */
    public function literal(): string
    {
        return 'n';
    }

    /**
     * @return lowercase-string
     */
    public function lowercase(): string
    {
        return 'x';
    }

    /**
     * @return non-empty-string
     */
    public function nonEmpty(): string
    {
        return 'name';
    }

    /**
     * @return non-falsy-string
     */
    public function nonFalsy(): string
    {
        return 'x';
    }

    /**
     * @return numeric-string
     */
    public function numeric(): string
    {
        return '1';
    }

    /**
     * @return uppercase-string
     */
    public function uppercase(): string
    {
        return 'X';
    }
}
