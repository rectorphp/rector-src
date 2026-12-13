<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class PropertyAndArrayFetch
{
    private string $status = 'a';

    private static string $type = 'a';

    public function run(array $items): bool
    {
        if ($this->status !== 'a' && $this->status !== 'b' && $this->status !== 'c') {
            return true;
        }

        if (self::$type !== 'a' && self::$type !== 'b' && self::$type !== 'c') {
            return true;
        }

        return $items['key'] !== 'a' && $items['key'] !== 'b' && $items['key'] !== 'c';
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class PropertyAndArrayFetch
{
    private string $status = 'a';

    private static string $type = 'a';

    public function run(array $items): bool
    {
        if (!in_array($this->status, ['a', 'b', 'c'], true)) {
            return true;
        }

        if (!in_array(self::$type, ['a', 'b', 'c'], true)) {
            return true;
        }

        return !in_array($items['key'], ['a', 'b', 'c'], true);
    }
}

?>
