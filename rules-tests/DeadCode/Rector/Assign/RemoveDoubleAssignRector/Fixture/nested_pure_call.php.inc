<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

function nestedPureCall(array $row, string $name)
{
    $title = trim(strtolower($row['title'] . $name));
    $title = trim((string) $name);

    return $title;
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

function nestedPureCall(array $row, string $name)
{
    $title = trim((string) $name);

    return $title;
}

?>
