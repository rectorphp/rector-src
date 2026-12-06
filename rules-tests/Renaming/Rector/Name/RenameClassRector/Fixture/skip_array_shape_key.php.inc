<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class SkipArrayShapeKey
{
    /**
     * @param array{countable: int, Countable: \Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\OldClass} $value
     * @return object{countable: int}
     */
    public function run(array $value): object
    {
        return (object) ['countable' => $value['countable']];
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class SkipArrayShapeKey
{
    /**
     * @param array{countable: int, Countable: \Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\NewClass} $value
     * @return object{countable: int}
     */
    public function run(array $value): object
    {
        return (object) ['countable' => $value['countable']];
    }
}

?>
