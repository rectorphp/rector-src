<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class SkipArrayShapeKey
{
    /**
     * @param array{countable: int, Countable: string} $value
     * @return object{countable: int}
     */
    public function run(array $value): object
    {
        return (object) ['countable' => $value['countable']];
    }
}
