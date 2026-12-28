<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class PropertyWithoutPointerUse
{
    private array $cache = [];

    public function removeOldest(): void
    {
        reset($this->cache);
        $oldestKey = key($this->cache);
        unset($this->cache[$oldestKey]);
    }

    public function second(array $items): mixed
    {
        return next($items);
    }
}

?>
-----
<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class PropertyWithoutPointerUse
{
    private array $cache = [];

    public function removeOldest(): void
    {
        $oldestKey = array_key_first($this->cache);
        unset($this->cache[$oldestKey]);
    }

    public function second(array $items): mixed
    {
        return next($items);
    }
}

?>
