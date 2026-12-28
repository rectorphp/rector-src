<?php

namespace Rector\Tests\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector\Fixture;

final class ThrowAfterExhaustiveSwitch
{
    public static function makeIterator(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;

            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);

            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException('Not an expected iterable type');
    }
}
-----
<?php

declare(strict_types=1);

namespace Rector\Tests\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector\Fixture;

final class ThrowAfterExhaustiveSwitch
{
    public static function makeIterator(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;

            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);

            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException('Not an expected iterable type');
    }
}
