<?php

namespace Rector\Tests\CodeQuality\Rector\Foreach_\ForeachToInArrayRector\Fixture;

final class KeepComments
{
    public function run(array $items)
    {
        // look for the value
        foreach ($items as $item) {
            if ($item === 'something') {
                return true;
            }
        }

        // nothing found
        return false;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Foreach_\ForeachToInArrayRector\Fixture;

final class KeepComments
{
    public function run(array $items)
    {
        // look for the value
        // nothing found
        return in_array('something', $items, true);
    }
}

?>
