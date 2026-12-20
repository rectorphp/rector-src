<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class DocblockNarrowedNativeType
{
    /**
     * @param non-empty-string $name
     */
    public function nonEmptyString(string $name, int $number)
    {
        if (! is_string($name) || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @param string[] $items
     */
    public function arrayItems(array $items, int $number)
    {
        if (! is_array($items) || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @param int<2, 36> $base
     */
    public function nullCompare(int $base, int $number)
    {
        if ($base === null || $number > 50) {
            return 'yes';
        }

        return 'no';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class DocblockNarrowedNativeType
{
    /**
     * @param non-empty-string $name
     */
    public function nonEmptyString(string $name, int $number)
    {
        if ($number > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @param string[] $items
     */
    public function arrayItems(array $items, int $number)
    {
        if ($number > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @param int<2, 36> $base
     */
    public function nullCompare(int $base, int $number)
    {
        if ($number > 50) {
            return 'yes';
        }

        return 'no';
    }
}

?>
