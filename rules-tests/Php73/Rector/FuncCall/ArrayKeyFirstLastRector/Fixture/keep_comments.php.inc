<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class KeepComments
{
    public function run(array $items)
    {
        // move to the last one
        end($items);
        // read its key
        $lastKey = key($items);

        return $lastKey;
    }

    public function runWithoutNextComment(array $items)
    {
        // the first one wins
        reset($items);

        return key($items);
    }
}

?>
-----
<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class KeepComments
{
    public function run(array $items)
    {
        // move to the last one
        // read its key
        $lastKey = array_key_last($items);

        return $lastKey;
    }

    public function runWithoutNextComment(array $items)
    {
        // the first one wins
        return array_key_first($items);
    }
}

?>
