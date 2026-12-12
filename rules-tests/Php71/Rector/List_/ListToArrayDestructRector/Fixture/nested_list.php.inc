<?php

namespace Rector\Tests\Php71\Rector\List_\ListToArrayDestructRector\Fixture;

final class NestedList
{
    public function run(array $row, array $rows)
    {
        list(list($id, $name), $total) = $row;
        list('user' => list('id' => $userId, 'tags' => list(, $secondTag)), 'total' => $userTotal) = $row;

        foreach ($rows as $key => list($value, list($from, $to))) {
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php71\Rector\List_\ListToArrayDestructRector\Fixture;

final class NestedList
{
    public function run(array $row, array $rows)
    {
        [[$id, $name], $total] = $row;
        ['user' => ['id' => $userId, 'tags' => [, $secondTag]], 'total' => $userTotal] = $row;

        foreach ($rows as $key => [$value, [$from, $to]]) {
        }
    }
}

?>
