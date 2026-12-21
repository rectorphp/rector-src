<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

abstract class DocblockSubclassBase
{
}

final class DocblockSubclassChild extends DocblockSubclassBase
{
    public string $name;
}

final class SkipTypedPropertyOfDocblockSubclass
{
    /**
     * @param DocblockSubclassChild $base
     */
    public function run(DocblockSubclassBase $base): bool
    {
        return isset($base->name);
    }
}
