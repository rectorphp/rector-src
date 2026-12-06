<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class ShapeKeysSameNameAsRenamedClass
{
    /**
     * @param array{countable: \Countable} $items
     */
    public function arrayShape(array $items)
    {
    }

    /**
     * @param object{countable: \Countable} $item
     */
    public function objectShape(object $item)
    {
    }

    /**
     * @return list<array{countable?: \Countable}>
     */
    public function nestedOptionalKey(): array
    {
        return [];
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class ShapeKeysSameNameAsRenamedClass
{
    /**
     * @param array{countable: \stdClass} $items
     */
    public function arrayShape(array $items)
    {
    }

    /**
     * @param object{countable: \stdClass} $item
     */
    public function objectShape(object $item)
    {
    }

    /**
     * @return list<array{countable?: \stdClass}>
     */
    public function nestedOptionalKey(): array
    {
        return [];
    }
}

?>
