<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class SkipUninitializedTypedProperty
{
    private string $name;

    private static array $items;

    public function run()
    {
        // throws an Error when the property is not initialized
        $this->name;
        self::$items;
    }
}
