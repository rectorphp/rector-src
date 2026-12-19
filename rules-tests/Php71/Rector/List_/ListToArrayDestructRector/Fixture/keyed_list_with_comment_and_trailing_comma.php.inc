<?php

namespace Rector\Tests\Php71\Rector\List_\ListToArrayDestructRector\Fixture;

final class KeyedListWithCommentAndTrailingComma
{
    public function run(array $data)
    {
        list(
            'a' => $a, // first
            'b' => $b,
        ) = $data;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php71\Rector\List_\ListToArrayDestructRector\Fixture;

final class KeyedListWithCommentAndTrailingComma
{
    public function run(array $data)
    {
        [
            'a' => $a,
            // first
            'b' => $b,
        ] = $data;
    }
}

?>
