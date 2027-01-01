<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class ClassWithRequiredConstructorParam
{
    public function __construct(private int $direction)
    {
    }

    public function run(array $values): array
    {
        usort($values, ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\ClassWithRequiredConstructorParam', 'sort']);
        usort($values, [self::class, 'sort']);

        return $values;
    }

    public static function sort(array $first, array $second): int
    {
        return $first <=> $second;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class ClassWithRequiredConstructorParam
{
    public function __construct(private int $direction)
    {
    }

    public function run(array $values): array
    {
        usort($values, \Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\ClassWithRequiredConstructorParam::sort(...));
        usort($values, self::sort(...));

        return $values;
    }

    public static function sort(array $first, array $second): int
    {
        return $first <=> $second;
    }
}

?>
