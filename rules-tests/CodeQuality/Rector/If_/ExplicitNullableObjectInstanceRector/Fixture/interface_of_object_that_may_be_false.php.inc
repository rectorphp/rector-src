<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

final class InterfaceOfObjectThatMayBeFalse
{
    public function run(?\Countable $countable, ?\Iterator $iterator, ?\Traversable $traversable, ?\Stringable $stringable): int
    {
        if ($countable) {
            return 1;
        }

        if ($iterator) {
            return 2;
        }

        if ($traversable) {
            return 3;
        }

        if ($stringable) {
            return 4;
        }

        return 0;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

final class InterfaceOfObjectThatMayBeFalse
{
    public function run(?\Countable $countable, ?\Iterator $iterator, ?\Traversable $traversable, ?\Stringable $stringable): int
    {
        if ($countable instanceof \Countable) {
            return 1;
        }

        if ($iterator instanceof \Iterator) {
            return 2;
        }

        if ($traversable instanceof \Traversable) {
            return 3;
        }

        if ($stringable instanceof \Stringable) {
            return 4;
        }

        return 0;
    }
}

?>
