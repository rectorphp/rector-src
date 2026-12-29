<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ReturnDynamicCall
{
    public function negatedCall(callable $sort)
    {
        return function ($first, $second) use ($sort) {
            return -$sort($first, $second);
        };
    }

    public function knownClosure()
    {
        $replacer = function (string $value): ?string {
            return $value ?: null;
        };

        return function (string $value) use ($replacer) {
            return $replacer($value);
        };
    }

    public function newByClassName(bool $isObject)
    {
        $class = $isObject ? \ArrayObject::class : \ArrayIterator::class;

        return function (array $items) use ($class) {
            return new $class($items);
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ReturnDynamicCall
{
    public function negatedCall(callable $sort)
    {
        return function ($first, $second) use ($sort): float|int {
            return -$sort($first, $second);
        };
    }

    public function knownClosure()
    {
        $replacer = function (string $value): ?string {
            return $value ?: null;
        };

        return function (string $value) use ($replacer): ?string {
            return $replacer($value);
        };
    }

    public function newByClassName(bool $isObject)
    {
        $class = $isObject ? \ArrayObject::class : \ArrayIterator::class;

        return function (array $items) use ($class): \ArrayObject|\ArrayIterator {
            return new $class($items);
        };
    }
}

?>
