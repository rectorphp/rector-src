<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

function dimFetchOnArray(array $items, string $name)
{
    $items['foo'];
    $name[0];

    return $items;
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

function dimFetchOnArray(array $items, string $name)
{
    return $items;
}

?>
