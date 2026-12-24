<?php

namespace Rector\Tests\CodeQuality\Rector\AssignOp\NewArrayItemConcatAssignToAssignRector\Fixture;

class CastNonString
{
    public function run(array $items, int $count, string $name)
    {
        $items[] .= $count;
        $items[] .= $name;

        return $items;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\AssignOp\NewArrayItemConcatAssignToAssignRector\Fixture;

class CastNonString
{
    public function run(array $items, int $count, string $name)
    {
        $items[] = (string) $count;
        $items[] = $name;

        return $items;
    }
}

?>
