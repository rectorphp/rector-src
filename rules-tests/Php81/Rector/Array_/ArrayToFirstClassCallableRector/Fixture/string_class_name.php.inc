<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class StringClassName
{
    public function run(array $values): array
    {
        uasort($values, ['\Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassName', 'sortByWeight']);
        usort($values, ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassName', 'sortByWeight']);

        return $values;
    }

    private static function sortByWeight(array $first, array $second): int
    {
        return $first['weight'] <=> $second['weight'];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class StringClassName
{
    public function run(array $values): array
    {
        uasort($values, \Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassName::sortByWeight(...));
        usort($values, \Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassName::sortByWeight(...));

        return $values;
    }

    private static function sortByWeight(array $first, array $second): int
    {
        return $first['weight'] <=> $second['weight'];
    }
}

?>
