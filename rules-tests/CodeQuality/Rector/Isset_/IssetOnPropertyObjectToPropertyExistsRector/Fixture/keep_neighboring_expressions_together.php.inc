<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class KeepNeighboringExpressionsTogether
{
    private $key;

    public function hasAll(array $first, array $second): bool
    {
        return isset($first['a'], $second['b'], $this->key);
    }

    public function hasNotAll(array $first, array $second): bool
    {
        return ! isset($first['a'], $second['b'], $this->key);
    }

    public function hasAround(array $first, array $second): bool
    {
        return isset($first['a'], $this->key, $second['b']);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class KeepNeighboringExpressionsTogether
{
    private $key;

    public function hasAll(array $first, array $second): bool
    {
        return isset($first['a'], $second['b']) && $this->key !== null;
    }

    public function hasNotAll(array $first, array $second): bool
    {
        return !isset($first['a'], $second['b']) || $this->key === null;
    }

    public function hasAround(array $first, array $second): bool
    {
        return isset($first['a']) && $this->key !== null && isset($second['b']);
    }
}

?>
